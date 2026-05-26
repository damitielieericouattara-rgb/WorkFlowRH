<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
Session::start();

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$resource = $_GET['resource'] ?? trim(str_replace('/api/v1/', '', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''), '/');
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input') ?: '[]', true) ?: [];

function api_user(): ?array
{
    if (Session::get('logged_in')) {
        return Auth::user();
    }
    return Middleware::apiAuth();
}

function api_ok($data = [], string $message = 'OK'): void
{
    json_response(['success' => true, 'message' => $message, 'data' => $data]);
}

function api_fail(string $message, int $code = 400): void
{
    json_response(['success' => false, 'message' => $message], $code);
}

try {
    if ($resource === 'login' && $method === 'POST') {
        $result = Auth::attempt((string) ($input['email'] ?? ''), (string) ($input['password'] ?? ''), false);
        if (!$result['success']) {
            api_fail($result['message'], 401);
        }
        $token = bin2hex(random_bytes(32));
        Database::insert('api_tokens', [
            'user_id' => (int) user_id(),
            'token_hash' => hash('sha256', $token),
            'name' => 'Session API',
            'expires_at' => date('Y-m-d H:i:s', time() + 86400),
        ]);
        api_ok(['token' => $token, 'user' => Auth::user()], 'Connexion réussie');
    }

    $user = api_user();
    if (!$user) {
        api_fail('Authentification requise.', 401);
    }
    $uid = (int) $user['id'];
    $role = $user['role_slug'] ?? role_slug();

    match ($resource) {
        'employees' => api_ok(Employee::all()),
        'presences', 'attendance' => $method === 'POST'
            ? api_ok(AttendanceModel::punch($uid, (string) ($input['action'] ?? 'check_in'), isset($input['latitude']) ? (float) $input['latitude'] : null, isset($input['longitude']) ? (float) $input['longitude'] : null, (string) ($input['method'] ?? 'gps')))
            : api_ok(in_array($role, ['super_admin', 'admin_rh'], true) ? AttendanceModel::today() : AttendanceModel::history($uid)),
        'conges', 'leaves' => $method === 'POST'
            ? api_ok(['id' => LeaveModel::request($uid, $input)], 'Demande envoyée')
            : api_ok(in_array($role, ['super_admin', 'admin_rh'], true) ? LeaveModel::all() : LeaveModel::all(null, $uid)),
        'salaires', 'payroll' => api_ok(in_array($role, ['super_admin', 'admin_rh'], true) ? PayrollModel::all() : PayrollModel::all($uid)),
        'contracts' => api_ok(in_array($role, ['super_admin', 'admin_rh'], true) ? ContractModel::all() : ContractModel::all($uid)),
        'qr' => api_ok(AttendanceModel::generateQrToken($uid)),
        'notifications' => api_ok(NotificationModel::latest($uid)),
        'stats' => api_ok(['users' => UserModel::stats(), 'attendance' => AttendanceModel::stats()]),
        default => api_fail('Endpoint introuvable.', 404),
    };
} catch (Throwable $e) {
    api_fail(app_config('debug') ? $e->getMessage() : 'Erreur serveur.', 500);
}
