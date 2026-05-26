<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['super_admin']);
$pageTitle = 'Rôles & Permissions';
$roles = Database::fetchAll('SELECT r.*, COUNT(u.id) AS user_count FROM roles r LEFT JOIN users u ON u.role_id = r.id GROUP BY r.id ORDER BY r.level DESC');
$permissions = Database::fetchAll('SELECT * FROM permissions ORDER BY module, name');
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="grid grid-2">
    <div class="card"><h3>Rôles</h3>
        <table><thead><tr><th>Rôle</th><th>Niveau</th><th>Utilisateurs</th></tr></thead>
        <tbody><?php foreach ($roles as $r): ?><tr>
            <td><?= e($r['name']) ?> <small>(<?= e($r['slug']) ?>)</small></td>
            <td><?= $r['level'] ?></td>
            <td><?= (int)$r['user_count'] ?></td>
        </tr><?php endforeach; ?></tbody></table>
    </div>
    <div class="card"><h3>Permissions (RBAC)</h3>
        <div class="table-wrap"><table>
        <thead><tr><th>Module</th><th>Permission</th><th>Slug</th></tr></thead>
        <tbody><?php foreach ($permissions as $p): ?><tr>
            <td><?= e($p['module']) ?></td><td><?= e($p['name']) ?></td><td><code><?= e($p['slug']) ?></code></td>
        </tr><?php endforeach; ?></tbody></table></div>
    </div>
</div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
