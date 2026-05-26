<?php
declare(strict_types=1);

class Auth
{
    public static function attempt(string $email, string $password, bool $remember = false): array
    {
        $email = Security::sanitizeEmail($email);
        $ip = Security::clientIp();

        if (!Security::rateLimit($ip, 'login', 5, 900)) {
            self::logLogin(null, $email, 'locked', 'Trop de tentatives');
            return ['success' => false, 'message' => 'Trop de tentatives. Réessayez dans 15 minutes.'];
        }

        $user = Database::fetch(
            'SELECT u.*, r.slug AS role_slug, r.name AS role_name, r.level AS role_level
             FROM users u JOIN roles r ON r.id = u.role_id
             WHERE u.email = ? LIMIT 1',
            [$email]
        );

        if (!$user) {
            self::logLogin(null, $email, 'failed', 'Email inconnu');
            return ['success' => false, 'message' => 'Identifiants incorrects.'];
        }

        if (!$user['is_active']) {
            self::logLogin((int) $user['id'], $email, 'failed', 'Compte désactivé');
            return ['success' => false, 'message' => 'Compte désactivé. Contactez l\'administrateur.'];
        }

        if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
            self::logLogin((int) $user['id'], $email, 'locked', 'Compte verrouillé');
            return ['success' => false, 'message' => 'Compte temporairement verrouillé.'];
        }

        if (!Security::verifyPassword($password, $user['password_hash'])) {
            $attempts = (int) $user['failed_login_attempts'] + 1;
            $lockedUntil = null;
            if ($attempts >= 5) {
                $lockedUntil = date('Y-m-d H:i:s', time() + 1800);
            }
            Database::update('users', [
                'failed_login_attempts' => $attempts,
                'locked_until'          => $lockedUntil,
            ], 'id = ?', [(int) $user['id']]);
            self::logLogin((int) $user['id'], $email, 'failed', 'Mot de passe incorrect');
            return ['success' => false, 'message' => 'Identifiants incorrects.'];
        }

        Security::resetRateLimit($ip, 'login');
        Database::update('users', [
            'failed_login_attempts' => 0,
            'locked_until'          => null,
            'last_login_at'         => date('Y-m-d H:i:s'),
            'last_login_ip'         => $ip,
        ], 'id = ?', [(int) $user['id']]);

        self::loginUser($user, $remember);
        self::logLogin((int) $user['id'], $email, 'success', 'Connexion réussie');
        audit_log('user.login', 'user', (int) $user['id']);

        return ['success' => true, 'message' => 'Connexion réussie.'];
    }

    public static function loginUser(array $user, bool $remember = false): void
    {
        Security::regenerateSession();
        $perms = Database::fetchAll(
            'SELECT p.slug FROM permissions p
             JOIN role_permissions rp ON rp.permission_id = p.id
             WHERE rp.role_id = ?',
            [(int) $user['role_id']]
        );

        Session::set('user_id', (int) $user['id']);
        Session::set('user_email', $user['email']);
        Session::set('user_name', $user['first_name'] . ' ' . $user['last_name']);
        Session::set('user_role_slug', $user['role_slug']);
        Session::set('user_role_id', (int) $user['role_id']);
        Session::set('user_department_id', $user['department_id']);
        Session::set('permissions', array_column($perms, 'slug'));
        Session::set('logged_in', true);

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', time() + 86400 * 30);
            Database::update('users', [
                'remember_token'      => hash('sha256', $token),
                'remember_expires_at' => $expires,
            ], 'id = ?', [(int) $user['id']]);
            setcookie('wfrh_remember', $token, [
                'expires'  => time() + 86400 * 30,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Strict',
            ]);
        }
    }

    public static function checkRemember(): bool
    {
        if (Session::get('logged_in')) {
            return true;
        }
        $token = $_COOKIE['wfrh_remember'] ?? null;
        if (!$token) {
            return false;
        }
        $hash = hash('sha256', $token);
        $user = Database::fetch(
            'SELECT u.*, r.slug AS role_slug FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.remember_token = ? AND u.remember_expires_at > NOW() AND u.is_active = 1',
            [$hash]
        );
        if ($user) {
            self::loginUser($user, true);
            return true;
        }
        return false;
    }

    public static function logout(): void
    {
        $uid = user_id();
        if ($uid) {
            Database::update('users', [
                'remember_token'      => null,
                'remember_expires_at' => null,
            ], 'id = ?', [$uid]);
            self::logLogin($uid, Session::get('user_email'), 'logout', 'Déconnexion');
            audit_log('user.logout', 'user', $uid);
        }
        setcookie('wfrh_remember', '', time() - 3600, '/');
        Session::destroy();
    }

    public static function user(): ?array
    {
        if (!Session::get('logged_in')) {
            return null;
        }
        return Database::fetch(
            'SELECT u.*, r.slug AS role_slug, r.name AS role_name, ep.job_title, ep.base_salary, ep.annual_leave_balance
             FROM users u
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN employee_profiles ep ON ep.user_id = u.id
             WHERE u.id = ?',
            [user_id()]
        );
    }

    public static function requestPasswordReset(string $email): array
    {
        $email = Security::sanitizeEmail($email);
        $user = Database::fetch('SELECT id, email, first_name FROM users WHERE email = ? AND is_active = 1', [$email]);
        if (!$user) {
            return ['success' => true, 'message' => 'Si cet email existe, un lien de réinitialisation a été envoyé.'];
        }
        $token = bin2hex(random_bytes(32));
        Database::update('users', [
            'password_reset_token'   => hash('sha256', $token),
            'password_reset_expires' => date('Y-m-d H:i:s', time() + 3600),
        ], 'id = ?', [(int) $user['id']]);
        Session::flash('reset_token_dev', $token);
        audit_log('user.password_reset_request', 'user', (int) $user['id']);
        return ['success' => true, 'message' => 'Si cet email existe, un lien de réinitialisation a été envoyé.', 'token' => $token];
    }

    public static function resetPassword(string $token, string $password): array
    {
        if (strlen($password) < 8) {
            return ['success' => false, 'message' => 'Le mot de passe doit contenir au moins 8 caractères.'];
        }
        $hash = hash('sha256', $token);
        $user = Database::fetch(
            'SELECT id FROM users WHERE password_reset_token = ? AND password_reset_expires > NOW()',
            [$hash]
        );
        if (!$user) {
            return ['success' => false, 'message' => 'Lien invalide ou expiré.'];
        }
        Database::update('users', [
            'password_hash'          => Security::hashPassword($password),
            'password_reset_token'   => null,
            'password_reset_expires' => null,
        ], 'id = ?', [(int) $user['id']]);
        audit_log('user.password_reset', 'user', (int) $user['id']);
        return ['success' => true, 'message' => 'Mot de passe mis à jour.'];
    }

    private static function logLogin(?int $userId, string $email, string $status, string $message): void
    {
        Database::insert('login_logs', [
            'user_id'    => $userId,
            'email'      => $email,
            'ip_address' => Security::clientIp(),
            'user_agent' => Security::userAgent(),
            'status'     => $status,
            'message'    => $message,
        ]);
    }
}
