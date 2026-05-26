<?php
declare(strict_types=1);

class Employee
{
    public static function all(?int $departmentId = null): array
    {
        $where = $departmentId ? 'WHERE u.department_id = ?' : '';
        $params = $departmentId ? [$departmentId] : [];
        return Database::fetchAll(
            "SELECT u.id, u.email, u.first_name, u.last_name, u.phone, u.employee_number, u.is_active,
                    r.name role_name, d.name department_name, ep.job_title, ep.hire_date, ep.base_salary,
                    ep.annual_leave_balance, ep.sick_leave_balance
             FROM users u
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN departments d ON d.id = u.department_id
             LEFT JOIN employee_profiles ep ON ep.user_id = u.id
             $where
             ORDER BY u.last_name, u.first_name",
            $params
        );
    }

    public static function departments(): array
    {
        return Database::fetchAll('SELECT * FROM departments ORDER BY name');
    }

    public static function create(array $data): int
    {
        $id = Database::insert('users', [
            'role_id' => (int) $data['role_id'],
            'department_id' => $data['department_id'] ?: null,
            'email' => Security::sanitizeEmail((string) $data['email']),
            'password_hash' => Security::hashPassword((string) ($data['password'] ?: 'Admin@2026')),
            'first_name' => trim((string) $data['first_name']),
            'last_name' => trim((string) $data['last_name']),
            'phone' => trim((string) ($data['phone'] ?? '')),
            'employee_number' => trim((string) ($data['employee_number'] ?? '')),
            'is_active' => 1,
        ]);
        Database::insert('employee_profiles', [
            'user_id' => $id,
            'hire_date' => $data['hire_date'] ?: date('Y-m-d'),
            'job_title' => trim((string) ($data['job_title'] ?? '')),
            'base_salary' => (float) ($data['base_salary'] ?? 0),
            'annual_leave_balance' => 30,
            'sick_leave_balance' => 15,
        ]);
        audit_log('employee.create', 'user', $id, null, $data);
        return $id;
    }
}
