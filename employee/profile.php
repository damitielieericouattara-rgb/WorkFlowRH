<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireAuth();
$pageTitle = 'Mon profil';
$user = Auth::user();
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<section class="card"><h1>Profil</h1><div class="grid grid-2"><div><label>Nom complet</label><input value="<?= e($user['first_name'].' '.$user['last_name']) ?>" readonly></div><div><label>Email</label><input value="<?= e($user['email']) ?>" readonly></div><div><label>Poste</label><input value="<?= e($user['job_title'] ?? '') ?>" readonly></div><div><label>Rôle</label><input value="<?= e($user['role_name']) ?>" readonly></div></div></section>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
