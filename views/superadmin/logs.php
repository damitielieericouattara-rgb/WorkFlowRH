<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['super_admin']);
$pageTitle = 'Logs sécurité';
$loginLogs = Database::fetchAll('SELECT l.*, u.first_name, u.last_name FROM login_logs l LEFT JOIN users u ON u.id = l.user_id ORDER BY l.created_at DESC LIMIT 100');
$auditLogs = Database::fetchAll('SELECT a.*, u.first_name, u.last_name FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id ORDER BY a.created_at DESC LIMIT 100');
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="grid grid-2">
    <div class="card"><h3>Connexions</h3>
        <div class="table-wrap"><table><thead><tr><th>Date</th><th>Email</th><th>IP</th><th>Statut</th></tr></thead>
        <tbody><?php foreach ($loginLogs as $l): ?><tr>
            <td><?= format_datetime($l['created_at']) ?></td>
            <td><?= e($l['email']) ?></td>
            <td><?= e($l['ip_address']) ?></td>
            <td><span class="badge badge-<?= $l['status']==='success'?'success':'danger' ?>"><?= e($l['status']) ?></span></td>
        </tr><?php endforeach; ?></tbody></table></div>
    </div>
    <div class="card"><h3>Audit trail</h3>
        <div class="table-wrap"><table><thead><tr><th>Date</th><th>Utilisateur</th><th>Action</th></tr></thead>
        <tbody><?php foreach ($auditLogs as $a): ?><tr>
            <td><?= format_datetime($a['created_at']) ?></td>
            <td><?= e(($a['first_name']??'').' '.($a['last_name']??'Système')) ?></td>
            <td><?= e($a['action']) ?></td>
        </tr><?php endforeach; ?></tbody></table></div>
    </div>
</div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
