<?php
require_once __DIR__ . '/includes/bootstrap.php';
Session::start();
Auth::logout();
Session::flash('success', 'Vous êtes déconnecté.');
redirect(base_url('login.php'));
