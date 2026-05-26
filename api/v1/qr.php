<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Session::start();
if (!Session::get('logged_in')) {
    json_response(['error' => 'Unauthorized'], 401);
}
json_response(AttendanceModel::generateQrToken((int) user_id()));
