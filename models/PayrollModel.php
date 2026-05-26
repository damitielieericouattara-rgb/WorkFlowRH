<?php
declare(strict_types=1);

class PayrollModel
{
    public static function all(?int $userId = null): array
    {
        $where = $userId ? 'WHERE p.user_id = ?' : '';
        $params = $userId ? [$userId] : [];
        return Database::fetchAll(
            "SELECT p.*, u.first_name, u.last_name, u.employee_number, ep.cnps_number
             FROM payrolls p
             JOIN users u ON u.id = p.user_id
             LEFT JOIN employee_profiles ep ON ep.user_id = u.id
             $where
             ORDER BY p.period_year DESC, p.period_month DESC",
            $params
        );
    }

    public static function generate(int $userId, int $month, int $year, float $bonuses = 0, float $deductions = 0): int
    {
        $profile = Database::fetch('SELECT base_salary FROM employee_profiles WHERE user_id = ?', [$userId]);
        $base = (float) ($profile['base_salary'] ?? 0);
        $overtimeMinutes = (int) (Database::fetch(
            'SELECT COALESCE(SUM(overtime_minutes),0) m FROM attendance_sessions WHERE user_id = ? AND MONTH(work_date)=? AND YEAR(work_date)=?',
            [$userId, $month, $year]
        )['m'] ?? 0);
        $overtimeHours = round($overtimeMinutes / 60, 2);
        $hourly = $base / 173.33;
        $overtimeAmount = $hourly * $overtimeHours * (float) setting('overtime_rate', '1.25');
        $gross = $base + $overtimeAmount + $bonuses;
        $cnps = $gross * (float) setting('cnps_rate', '0.063');
        $tax = $gross * (float) setting('tax_rate', '0.10');
        $net = $gross - $cnps - $tax - $deductions;
        $workedDays = (float) (Database::fetch(
            'SELECT COUNT(*) c FROM attendance_sessions WHERE user_id = ? AND MONTH(work_date)=? AND YEAR(work_date)=? AND status="present"',
            [$userId, $month, $year]
        )['c'] ?? 0);

        $id = Database::insert('payrolls', [
            'user_id' => $userId,
            'period_month' => $month,
            'period_year' => $year,
            'base_salary' => $base,
            'overtime_amount' => round($overtimeAmount, 2),
            'bonuses' => $bonuses,
            'deductions' => $deductions,
            'cnps_amount' => round($cnps, 2),
            'tax_amount' => round($tax, 2),
            'gross_salary' => round($gross, 2),
            'net_salary' => round($net, 2),
            'worked_days' => $workedDays,
            'overtime_hours' => $overtimeHours,
            'status' => 'draft',
        ]);
        audit_log('payroll.generate', 'payroll', $id);
        return $id;
    }

    public static function validatePayroll(int $payrollId): void
    {
        Database::update('payrolls', [
            'status' => 'validated',
            'validated_by' => user_id(),
            'validated_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [$payrollId]);
        audit_log('payroll.validate', 'payroll', $payrollId);
    }
}
