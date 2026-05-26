<?php
declare(strict_types=1);

class Middleware
{
    public static function requireAuth(): void
    {
        Session::start();
        Auth::checkRemember();
        if (!Session::get('logged_in')) {
            redirect(base_url('login.php'));
        }
    }

    public static function requireGuest(): void
    {
        Session::start();
        Auth::checkRemember();
        if (Session::get('logged_in')) {
            redirect(dashboard_route());
        }
    }

    public static function requireRole(array $roles): void
    {
        self::requireAuth();
        if (!in_array(role_slug(), $roles, true)) {
            http_response_code(403);
            view('errors/403');
            exit;
        }
    }

    public static function requirePermission(string $permission): void
    {
        self::requireAuth();
        if (!can($permission)) {
            http_response_code(403);
            view('errors/403');
            exit;
        }
    }

    public static function validateCsrf(): void
    {
        if (is_post()) {
            $token = post('_csrf_token');
            if (!Security::validateCsrf($token)) {
                http_response_code(419);
                Session::flash('error', 'Token CSRF invalide. Rechargez la page.');
                redirect($_SERVER['HTTP_REFERER'] ?? base_url('login.php'));
            }
        }
    }

    public static function apiAuth(): ?array
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (!preg_match('/Bearer\s+(.+)/i', $header, $m)) {
            return null;
        }
        $token = trim($m[1]);
        $hash = hash('sha256', $token);
        return Database::fetch(
            'SELECT u.*, r.slug AS role_slug FROM api_tokens t
             JOIN users u ON u.id = t.user_id
             JOIN roles r ON r.id = u.role_id
             WHERE t.token_hash = ? AND (t.expires_at IS NULL OR t.expires_at > NOW()) AND u.is_active = 1',
            [$hash]
        );
    }
}
