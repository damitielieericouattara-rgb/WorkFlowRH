<?php
declare(strict_types=1);

class LeaveModel
{
    public static function types(): array
    {
        return Database::fetchAll('SELECT * FROM leave_types WHERE is_active = 1 ORDER BY name');
    }

    public static function all(?int $departmentId = null, ?int $userId = null): array
    {
        $where = [];
        $params = [];
        if ($departmentId) {
            $where[] = 'u.department_id = ?';
            $params[] = $departmentId;
        }
        if ($userId) {
            $where[] = 'lr.user_id = ?';
            $params[] = $userId;
        }
        $sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        return Database::fetchAll(
            "SELECT lr.*, lt.name leave_type_name, lt.color, u.first_name, u.last_name, u.employee_number
             FROM leave_requests lr
             JOIN leave_types lt ON lt.id = lr.leave_type_id
             JOIN users u ON u.id = lr.user_id
             $sqlWhere
             ORDER BY lr.created_at DESC",
            $params
        );
    }

    public static function request(int $userId, array $data): int
    {
        $id = Database::insert('leave_requests', [
            'user_id' => $userId,
            'leave_type_id' => (int) $data['leave_type_id'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'days_count' => 0,
            'reason' => trim((string) ($data['reason'] ?? '')),
            'status' => 'pending',
        ]);
        $employee = Database::fetch('SELECT department_id FROM users WHERE id = ?', [$userId]);
        $manager = Database::fetch('SELECT manager_id FROM departments WHERE id = ?', [(int) ($employee['department_id'] ?? 0)]);
        if ($manager && $manager['manager_id']) {
            notify((int) $manager['manager_id'], 'leave', 'Demande de congé', 'Une demande attend votre validation.', 'manager/leaves.php');
        }
        audit_log('leave.request', 'leave', $id, null, $data);
        return $id;
    }

    public static function approve(int $leaveId, string $level, bool $approved, ?string $comment = null): void
    {
        $status = $level === 'hr'
            ? ($approved ? 'hr_approved' : 'hr_rejected')
            : ($approved ? 'manager_approved' : 'manager_rejected');
        $fields = [
            'status' => $status,
            $level . '_id' => user_id(),
            $level . '_comment' => $comment,
            $level . '_action_at' => date('Y-m-d H:i:s'),
        ];
        Database::update('leave_requests', $fields, 'id = ?', [$leaveId]);
        $leave = Database::fetch('SELECT user_id, days_count FROM leave_requests WHERE id = ?', [$leaveId]);
        if ($leave) {
            notify((int) $leave['user_id'], 'leave', 'Statut congé mis à jour', 'Votre demande est maintenant: ' . $status, 'employee/leaves.php');
            if ($status === 'hr_approved') {
                Database::query('UPDATE employee_profiles SET annual_leave_balance = GREATEST(0, annual_leave_balance - ?) WHERE user_id = ?', [(float) $leave['days_count'], (int) $leave['user_id']]);
            }
        }
        audit_log('leave.' . $status, 'leave', $leaveId);
    }
}
