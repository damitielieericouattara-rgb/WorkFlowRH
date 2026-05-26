<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
Middleware::requireRole(['admin_rh', 'super_admin']);

$month = (int) get('month', date('n'));
$year = (int) get('year', date('Y'));
$rows = Database::fetchAll(
    'SELECT p.net_salary, u.first_name, u.last_name, ep.bank_name, ep.bank_account
     FROM payrolls p JOIN users u ON u.id = p.user_id
     LEFT JOIN employee_profiles ep ON ep.user_id = u.id
     WHERE p.period_month = ? AND p.period_year = ? AND p.status IN ("validated","paid")',
    [$month, $year]
);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="virements_' . $year . '_' . $month . '.csv"');
$out = fopen('php://output', 'w');
fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
fputcsv($out, ['Nom', 'Banque', 'Compte', 'Montant net'], ';');
foreach ($rows as $r) {
    fputcsv($out, [$r['first_name'] . ' ' . $r['last_name'], $r['bank_name'] ?? '', $r['bank_account'] ?? '', $r['net_salary']], ';');
}
exit;
