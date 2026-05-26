<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireAuth();
$id = (int) ($_GET['id'] ?? 0);
$rows = PayrollModel::all(role_slug() === 'employee' ? (int)user_id() : null);
$payroll = null;
foreach ($rows as $row) {
    if ((int)$row['id'] === $id) $payroll = $row;
}
if (!$payroll) {
    http_response_code(404);
    exit('Fiche introuvable');
}
echo PdfGenerator::payslip($payroll, ['name' => setting('company_name', 'WorkFlowRH'), 'address' => setting('company_address', '')]);
