<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['super_admin']);
$pageTitle = 'Configuration système';
$settings = Database::fetchAll('SELECT * FROM system_settings ORDER BY setting_key');
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<h1>Configuration</h1><div class="table-wrap"><table><thead><tr><th>Clé</th><th>Valeur</th><th>Type</th><th>Description</th></tr></thead><tbody><?php foreach ($settings as $s): ?><tr><td><?= e($s['setting_key']) ?></td><td><?= e($s['setting_value']) ?></td><td><?= e($s['setting_type']) ?></td><td><?= e($s['description']) ?></td></tr><?php endforeach; ?></tbody></table></div>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
