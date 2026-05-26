<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['super_admin']);
$pageTitle = 'Logs sécurité';
$rows = UserModel::logs();
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<h1>Audit trail</h1><div class="table-wrap"><table><thead><tr><th>Date</th><th>Utilisateur</th><th>Action</th><th>Entité</th><th>IP</th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td><?= format_datetime($r['created_at']) ?></td><td><?= e($r['user_name'] ?: $r['email']) ?></td><td><?= e($r['action']) ?></td><td><?= e($r['entity_type'].' #'.$r['entity_id']) ?></td><td><?= e($r['ip_address']) ?></td></tr><?php endforeach; ?></tbody></table></div>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
