<?php
declare(strict_types=1);

class AttendanceModel
{
    public static function today(?int $departmentId = null): array
    {
        $where = $departmentId ? 'AND u.department_id = ?' : '';
        $params = $departmentId ? [$departmentId] : [];
        return Database::fetchAll(
            "SELECT a.*, u.first_name, u.last_name, u.employee_number, d.name department_name
             FROM attendance_sessions a
             JOIN users u ON u.id = a.user_id
             LEFT JOIN departments d ON d.id = u.department_id
             WHERE a.work_date = CURDATE() $where
             ORDER BY a.check_in DESC",
            $params
        );
    }

    public static function history(int $userId, int $limit = 30): array
    {
        return Database::fetchAll(
            'SELECT * FROM attendance_sessions WHERE user_id = ? ORDER BY work_date DESC LIMIT ' . (int) $limit,
            [$userId]
        );
    }

    public static function stats(?int $departmentId = null): array
    {
        $where = $departmentId ? 'JOIN users u ON u.id = a.user_id WHERE u.department_id = ? AND' : 'WHERE';
        $params = $departmentId ? [$departmentId] : [];
        return [
            'present_today' => (int) (Database::fetch("SELECT COUNT(*) c FROM attendance_sessions a $where a.work_date = CURDATE()", $params)['c'] ?? 0),
            'late_today' => (int) (Database::fetch("SELECT COUNT(*) c FROM attendance_sessions a $where a.work_date = CURDATE() AND a.is_late = 1", $params)['c'] ?? 0),
            'overtime_month' => (int) (Database::fetch("SELECT COALESCE(SUM(overtime_minutes),0) c FROM attendance_sessions a $where MONTH(a.work_date)=MONTH(CURDATE()) AND YEAR(a.work_date)=YEAR(CURDATE())", $params)['c'] ?? 0),
        ];
    }

    public static function punch(int $userId, string $action, ?float $lat, ?float $lng, string $method = 'gps'): array
    {
        $today = date('Y-m-d');
        $now = date('Y-m-d H:i:s');
        $session = Database::fetch('SELECT * FROM attendance_sessions WHERE user_id = ? AND work_date = ?', [$userId, $today]);
        $lateLimit = $today . ' ' . setting('work_start_time', '08:00') . ':00';
        $lateTolerance = (int) setting('late_tolerance_minutes', '15');

        if ($action === 'check_in') {
            if ($session && $session['check_in']) {
                return ['success' => false, 'message' => 'Entrée déjà pointée aujourd’hui.'];
            }
            $lateMinutes = max(0, (int) floor((strtotime($now) - strtotime($lateLimit)) / 60) - $lateTolerance);
            $id = Database::insert('attendance_sessions', [
                'user_id' => $userId,
                'work_date' => $today,
                'check_in' => $now,
                'check_in_method' => $method,
                'check_in_lat' => $lat,
                'check_in_lng' => $lng,
                'is_late' => $lateMinutes > 0 ? 1 : 0,
                'late_minutes' => $lateMinutes,
                'status' => 'present',
            ]);
            self::record($id, $userId, 'check_in', $now, $method, $lat, $lng);
            audit_log('attendance.check_in', 'attendance', $id);
            return ['success' => true, 'message' => 'Entrée enregistrée.'];
        }

        if (!$session || !$session['check_in']) {
            return ['success' => false, 'message' => 'Pointage entrée requis avant la sortie.'];
        }
        if ($session['check_out']) {
            return ['success' => false, 'message' => 'Sortie déjà pointée aujourd’hui.'];
        }
        $total = max(0, (int) floor((strtotime($now) - strtotime((string) $session['check_in'])) / 60));
        $overtime = max(0, $total - 480);
        Database::update('attendance_sessions', [
            'check_out' => $now,
            'check_out_method' => $method,
            'check_out_lat' => $lat,
            'check_out_lng' => $lng,
            'total_minutes' => $total,
            'overtime_minutes' => $overtime,
        ], 'id = ?', [(int) $session['id']]);
        self::record((int) $session['id'], $userId, 'check_out', $now, $method, $lat, $lng);
        audit_log('attendance.check_out', 'attendance', (int) $session['id']);
        return ['success' => true, 'message' => 'Sortie enregistrée.'];
    }

    public static function generateQrToken(int $userId): array
    {
        $token = bin2hex(random_bytes(24));
        Database::insert('qr_tokens', [
            'token' => hash('sha256', $token),
            'user_id' => $userId,
            'expires_at' => date('Y-m-d H:i:s', time() + (int) setting('qr_refresh_seconds', '60')),
        ]);
        return [
            'token' => $token,
            'expires_at' => time() + (int) setting('qr_refresh_seconds', '60'),
            'payload' => base64_encode(json_encode(['u' => $userId, 't' => $token, 'exp' => time() + 60])),
        ];
    }

    private static function record(int $sessionId, int $userId, string $action, string $at, string $method, ?float $lat, ?float $lng): void
    {
        Database::insert('attendance_records', [
            'session_id' => $sessionId,
            'user_id' => $userId,
            'action' => $action,
            'recorded_at' => $at,
            'method' => $method,
            'latitude' => $lat,
            'longitude' => $lng,
            'ip_address' => Security::clientIp(),
            'device_info' => Security::userAgent(),
        ]);
    }
}
