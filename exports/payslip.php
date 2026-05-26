<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/PdfGenerator.php';
Middleware::requireAuth();

$id = (int) get('id', 0);
$payroll = PayrollModel::find($id);
if (!$payroll) { http_response_code(404); exit('Introuvable'); }

$uid = user_id();
if ($payroll['user_id'] != $uid && !can('payroll.view_all') && !can('payroll.manage')) {
    http_response_code(403); exit('Accès refusé');
}

$company = [
    'name' => Database::fetch("SELECT setting_value FROM system_settings WHERE setting_key = 'company_name'")['setting_value'] ?? 'WorkFlowRH',
    'address' => Database::fetch("SELECT setting_value FROM system_settings WHERE setting_key = 'company_address'")['setting_value'] ?? '',
];
echo PdfGenerator::payslip($payroll, $company);
