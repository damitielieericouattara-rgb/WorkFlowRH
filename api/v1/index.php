<?php
/**
 * API REST WorkFlowRH v1
 */
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$parts = explode('/', $uri);
$endpoint = end($parts);
if ($endpoint === 'index.php' || $endpoint === 'v1') {
    $endpoint = $_GET['resource'] ?? 'info';
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input') ?: '{}', true) ?? [];
$input = array_merge($_POST, $input);

try {
    switch ($endpoint) {
        case 'info':
            json_response(['app' => 'WorkFlowRH API', 'version' => '1.0', 'endpoints' => ['login', 'employees', 'attendance', 'leaves', 'payroll', 'notifications']]);
            break;

        case 'login':
            if ($method !== 'POST') json_response(['error' => 'Method not allowed'], 405);
            $ip = Security::clientIp();
            if (!Security::rateLimit($ip, 'api_login', 10, 900)) {
                json_response(['error' => 'Rate limit exceeded'], 429);
            }
            $result = Auth::attempt($input['email'] ?? '', $input['password'] ?? '');
            if (!$result['success']) json_response(['error' => $result['message']], 401);
            $user = Auth::user();
            $token = bin2hex(random_bytes(32));
            Database::insert('api_tokens', [
                'user_id'    => (int) $user['id'],
                'token_hash' => hash('sha256', $token),
                'name'       => 'API Session',
                'expires_at' => date('Y-m-d H:i:s', time() + 86400),
            ]);
            json_response(['token' => $token, 'user' => [
                'id' => $user['id'], 'email' => $user['email'],
                'name' => $user['first_name'] . ' ' . $user['last_name'],
                'role' => $user['role_slug'],
            ]]);
            break;

        default:
            $user = Middleware::apiAuth();
            if (!$user) json_response(['error' => 'Unauthorized'], 401);
            Database::query('UPDATE api_tokens SET last_used_at = NOW() WHERE token_hash = ?', [hash('sha256', trim(explode('Bearer', $_SERVER['HTTP_AUTHORIZATION'] ?? '')[1] ?? ''))]);

            switch ($endpoint) {
                case 'employees':
                    if (!in_array($user['role_slug'], ['super_admin', 'admin_rh'], true)) json_response(['error' => 'Forbidden'], 403);
                    json_response(['data' => UserModel::all()]);
                    break;
                case 'attendance':
                    if ($method === 'POST') {
                        $action = $input['action'] ?? 'check_in';
                        $result = $action === 'check_out'
                            ? AttendanceModel::checkOut((int)$user['id'], $input['method'] ?? 'gps', $input['lat'] ?? null, $input['lng'] ?? null)
                            : AttendanceModel::checkIn((int)$user['id'], $input['method'] ?? 'gps', $input['lat'] ?? null, $input['lng'] ?? null);
                        json_response($result);
                    }
                    json_response(['data' => AttendanceModel::history((int)$user['id'], $input['from'] ?? null, $input['to'] ?? null)]);
                    break;
                case 'leaves':
                    if ($method === 'POST') {
                        json_response(LeaveModel::request((int)$user['id'], $input));
                    }
                    json_response(['data' => LeaveModel::list(['user_id' => (int)$user['id']])]);
                    break;
                case 'payroll':
                    json_response(['data' => PayrollModel::list(['user_id' => (int)$user['id']])]);
                    break;
                case 'notifications':
                    json_response(['data' => NotificationModel::unread((int)$user['id'])]);
                    break;
                case 'qr':
                    json_response(AttendanceModel::generateQrToken((int)$user['id']));
                    break;
                default:
                    json_response(['error' => 'Not found'], 404);
            }
    }
} catch (Throwable $e) {
    json_response(['error' => app_config('debug') ? $e->getMessage() : 'Server error'], 500);
}
