<?php
/**
 * Actions centralisées (POST/AJAX)
 */
require_once dirname(__DIR__) . '/includes/bootstrap.php';

Session::start();
Middleware::requireAuth();
Middleware::validateCsrf();

$action = post('action', get('action', ''));
$uid = (int) user_id();

switch ($action) {
    case 'check_in':
        $result = AttendanceModel::checkIn($uid, post('method', 'manual'), post('lat') ? (float) post('lat') : null, post('lng') ? (float) post('lng') : null);
        break;
    case 'check_out':
        $result = AttendanceModel::checkOut($uid, post('method', 'manual'), post('lat') ? (float) post('lat') : null, post('lng') ? (float) post('lng') : null);
        break;
    case 'scan_qr':
        $result = AttendanceModel::scanQr((string) post('token'), $uid, post('lat') ? (float) post('lat') : null, post('lng') ? (float) post('lng') : null);
        break;
    case 'leave_request':
        $result = LeaveModel::request($uid, [
            'leave_type_id' => (int) post('leave_type_id'),
            'start_date'    => post('start_date'),
            'end_date'      => post('end_date'),
            'reason'        => post('reason'),
        ]);
        break;
    case 'leave_manager':
        if (!can('leaves.approve_manager')) { $result = ['success' => false, 'message' => 'Non autorisé']; break; }
        $result = LeaveModel::managerAction((int) post('leave_id'), $uid, post('approve') === '1', post('comment'));
        break;
    case 'leave_hr':
        if (!can('leaves.approve_hr')) { $result = ['success' => false, 'message' => 'Non autorisé']; break; }
        $result = LeaveModel::hrAction((int) post('leave_id'), $uid, post('approve') === '1', post('comment'));
        break;
    case 'payroll_calculate':
        if (!can('payroll.manage')) { $result = ['success' => false, 'message' => 'Non autorisé']; break; }
        $result = PayrollModel::calculate((int) post('user_id'), (int) post('month'), (int) post('year'));
        break;
    case 'payroll_validate':
        if (!can('payroll.manage')) { $result = ['success' => false, 'message' => 'Non autorisé']; break; }
        PayrollModel::validate((int) post('payroll_id'), $uid);
        $result = ['success' => true, 'message' => 'Paie validée.'];
        break;
    case 'user_create':
        if (!can('users.create')) { $result = ['success' => false, 'message' => 'Non autorisé']; break; }
        $id = UserModel::create([
            'role_id' => (int) post('role_id'),
            'department_id' => post('department_id') ?: null,
            'email' => post('email'),
            'password' => post('password'),
            'first_name' => post('first_name'),
            'last_name' => post('last_name'),
            'phone' => post('phone'),
            'employee_number' => post('employee_number'),
            'hire_date' => post('hire_date'),
            'job_title' => post('job_title'),
            'base_salary' => (float) post('base_salary'),
        ]);
        $result = ['success' => true, 'message' => 'Utilisateur créé.', 'id' => $id];
        break;
    case 'user_toggle':
        if (!can('users.edit')) { $result = ['success' => false, 'message' => 'Non autorisé']; break; }
        $u = UserModel::find((int) post('user_id'));
        Database::update('users', ['is_active' => $u['is_active'] ? 0 : 1], 'id = ?', [(int) post('user_id')]);
        $result = ['success' => true, 'message' => 'Statut mis à jour.'];
        break;
    case 'contract_create':
        if (!can('contracts.manage')) { $result = ['success' => false, 'message' => 'Non autorisé']; break; }
        $id = ContractModel::create([
            'user_id' => (int) post('user_id'),
            'contract_type' => post('contract_type'),
            'title' => post('title'),
            'start_date' => post('start_date'),
            'end_date' => post('end_date'),
            'salary' => (float) post('salary'),
            'status' => 'active',
        ], $uid);
        $result = ['success' => true, 'message' => 'Contrat créé.', 'id' => $id];
        break;
    case 'profile_update':
        UserModel::update($uid, [
            'first_name' => post('first_name'),
            'last_name' => post('last_name'),
            'phone' => post('phone'),
            'address' => post('address'),
            'city' => post('city'),
            'password' => post('password') ?: null,
        ]);
        Session::set('user_name', post('first_name') . ' ' . post('last_name'));
        $result = ['success' => true, 'message' => 'Profil mis à jour.'];
        break;
    case 'settings_update':
        if (!can('settings.manage')) { $result = ['success' => false, 'message' => 'Non autorisé']; break; }
        foreach (post('settings', []) as $key => $value) {
            Database::query('UPDATE system_settings SET setting_value = ? WHERE setting_key = ?', [$value, $key]);
        }
        $result = ['success' => true, 'message' => 'Configuration enregistrée.'];
        break;
    default:
        $result = ['success' => false, 'message' => 'Action inconnue.'];
}

if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    json_response($result);
}

Session::flash($result['success'] ? 'success' : 'error', $result['message']);
redirect($_SERVER['HTTP_REFERER'] ?? dashboard_route());
