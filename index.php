<?php
require_once __DIR__ . '/includes/bootstrap.php';
Session::start();
Auth::checkRemember();
if (Session::get('logged_in')) {
    redirect(dashboard_route());
}
redirect(base_url('login.php'));
