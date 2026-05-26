<?php
declare(strict_types=1);

class UserModel
{
    public static function stats(): array
    {
        return [
            'users' => (int) (Database::fetch('SELECT COUNT(*) c FROM users')['c'] ?? 0),
            'active' => (int) (Database::fetch('SELECT COUNT(*) c FROM users WHERE is_active = 1')['c'] ?? 0),
            'departments' => (int) (Database::fetch('SELECT COUNT(*) c FROM departments WHERE is_active = 1')['c'] ?? 0),
            'logs' => (int) (Database::fetch('SELECT COUNT(*) c FROM audit_logs WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)')['c'] ?? 0),
        ];
    }

    public static function all(): array
    {
        return Database::fetchAll(
            'SELECT u.*, r.name role_name, d.name department_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN departments d ON d.id = u.department_id
             ORDER BY u.created_at DESC'
        );
    }

    public static function roles(): array
    {
        return Database::fetchAll('SELECT * FROM roles ORDER BY level DESC');
    }

    public static function permissionsByRole(): array
    {
        return Database::fetchAll(
            'SELECT r.name role_name, p.module, GROUP_CONCAT(p.name ORDER BY p.name SEPARATOR ", ") permissions
             FROM roles r
             LEFT JOIN role_permissions rp ON rp.role_id = r.id
             LEFT JOIN permissions p ON p.id = rp.permission_id
             GROUP BY r.id, p.module
             ORDER BY r.level DESC, p.module'
        );
    }

    public static function logs(int $limit = 100): array
    {
        return Database::fetchAll(
            'SELECT l.*, u.email, CONCAT(u.first_name, " ", u.last_name) user_name
             FROM audit_logs l
             LEFT JOIN users u ON u.id = l.user_id
             ORDER BY l.created_at DESC
             LIMIT ' . (int) $limit
        );
    }
}
