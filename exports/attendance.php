<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
Middleware::requireAuth();
if (!can('attendance.view_all') && role_slug() !== 'manager') {
    http_response_code(403); exit;
}

$report = AttendanceModel::report([
    'from' => get('from', date('Y-m-01')),
    'to' => get('to', date('Y-m-d')),
    'user_id' => get('user_id') ?: null,
    'department_id' => get('department_id') ?: (role_slug() === 'manager' ? Session::get('user_department_id') : null),
]);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="presences_' . date('Y-m-d') . '.csv"');
$out = fopen('php://output', 'w');
fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
fputcsv($out, ['Matricule', 'Nom', 'Département', 'Date', 'Entrée', 'Sortie', 'Retard (min)', 'HS (min)', 'Méthode'], ';');
foreach ($report as $r) {
    fputcsv($out, [
        $r['employee_number'], $r['first_name'] . ' ' . $r['last_name'], $r['department_name'] ?? '',
        $r['work_date'], $r['check_in'], $r['check_out'], $r['late_minutes'], $r['overtime_minutes'], $r['check_in_method'],
    ], ';');
}
fclose($out);
exit;
