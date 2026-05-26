<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['super_admin']);
$pageTitle = 'Rôles et permissions';
$roles = UserModel::roles();
$perms = UserModel::permissionsByRole();
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<section class="grid grid-2"><article class="card"><h1>Rôles</h1><div class="table-wrap"><table><thead><tr><th>Rôle</th><th>Niveau</th><th>Description</th></tr></thead><tbody><?php foreach ($roles as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= $r['level'] ?></td><td><?= e($r['description']) ?></td></tr><?php endforeach; ?></tbody></table></div></article><article class="card"><h1>Permissions</h1><div class="table-wrap"><table><thead><tr><th>Rôle</th><th>Module</th><th>Permissions</th></tr></thead><tbody><?php foreach ($perms as $p): ?><tr><td><?= e($p['role_name']) ?></td><td><?= e($p['module']) ?></td><td><?= e($p['permissions']) ?></td></tr><?php endforeach; ?></tbody></table></div></article></section>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
