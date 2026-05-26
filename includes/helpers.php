<?php
declare(strict_types=1);

function app_config(?string $key = null)
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/config/app.php';
    }
    if ($key === null) {
        return $config;
    }
    return $config[$key] ?? null;
}

function base_url(string $path = ''): string
{
    $base = rtrim(app_config('url'), '/');
    $path = ltrim($path, '/');
    return $path ? $base . '/' . $path : $base;
}

function asset_url(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function e(?string $value): string
{
    return Security::escape($value);
}

function json_response(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function post(string $key, $default = null)
{
    return $_POST[$key] ?? $default;
}

function get(string $key, $default = null)
{
    return $_GET[$key] ?? $default;
}

function format_money(float $amount): string
{
    $currency = 'XOF';
    try {
        $row = Database::fetch("SELECT setting_value FROM system_settings WHERE setting_key = 'currency'");
        $currency = $row['setting_value'] ?? 'XOF';
    } catch (Throwable $e) {
    }
    return number_format($amount, 0, ',', ' ') . ' ' . $currency;
}

function format_date(?string $date, string $format = 'd/m/Y'): string
{
    if (!$date) return '-';
    return date($format, strtotime($date));
}

function format_datetime(?string $dt): string
{
    if (!$dt) return '-';
    return date('d/m/Y H:i', strtotime($dt));
}

function role_slug(): ?string
{
    return Session::get('user_role_slug');
}

function user_id(): ?int
{
    return Session::get('user_id');
}

function audit_log(string $action, ?string $entityType = null, ?int $entityId = null, ?array $old = null, ?array $new = null): void
{
    try {
        Database::insert('audit_logs', [
            'user_id'     => user_id(),
            'action'      => $action,
            'entity_type' => $entityType,
            'entity_id'   => $entityId,
            'old_values'  => $old ? json_encode($old) : null,
            'new_values'  => $new ? json_encode($new) : null,
            'ip_address'  => Security::clientIp(),
            'user_agent'  => Security::userAgent(),
        ]);
    } catch (Throwable $e) {
        // silent in dev
    }
}

function notify(int $userId, string $type, string $title, string $message, ?string $link = null): void
{
    Database::insert('notifications', [
        'user_id' => $userId,
        'type'    => $type,
        'title'   => $title,
        'message' => $message,
        'link'    => $link,
    ]);
}

function view(string $name, array $data = []): void
{
    extract($data);
    $viewFile = app_config('paths')['root'] . '/views/' . str_replace('.', '/', $name) . '.php';
    if (!file_exists($viewFile)) {
        http_response_code(404);
        echo 'Vue introuvable: ' . e($name);
        return;
    }
    require $viewFile;
}

function partial(string $name, array $data = []): void
{
    view('partials/' . $name, $data);
}

function dashboard_route(): string
{
    return match (role_slug()) {
        'super_admin' => base_url('admin/index.php'),
        'admin_rh'    => base_url('admin/index.php'),
        'manager'     => base_url('manager/index.php'),
        default       => base_url('employee/index.php'),
    };
}

function can(string $permission): bool
{
    $perms = Session::get('permissions', []);
    return in_array($permission, $perms, true) || role_slug() === 'super_admin';
}

function months_list(): array
{
    return [
        1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
        5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
        9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre',
    ];
}

function setting(string $key, ?string $default = null): ?string
{
    static $cache = [];
    if (!array_key_exists($key, $cache)) {
        try {
            $row = Database::fetch('SELECT setting_value FROM system_settings WHERE setting_key = ?', [$key]);
            $cache[$key] = $row['setting_value'] ?? $default;
        } catch (Throwable $e) {
            $cache[$key] = $default;
        }
    }
    return $cache[$key];
}

function require_page(string $file, array $roles = []): void
{
    $roles ? Middleware::requireRole($roles) : Middleware::requireAuth();
    require $file;
}
