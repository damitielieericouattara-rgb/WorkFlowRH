<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['super_admin']);
$pageTitle = 'Super Admin';
$userStats = UserModel::stats();
$attendance = AttendanceModel::todayStats();
$massSalary = PayrollModel::massSalary((int)date('n'), (int)date('Y'));
$loginFails = Database::fetch('SELECT COUNT(*) AS c FROM login_logs WHERE status = "failed" AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)')['c'];
require dirname(__DIR__) . '/partials/layout_start.php';
$extraScripts = ['charts.js'];
?>
<div class="grid grid-4">
    <div class="card"><h3>Effectif actif</h3><div class="stat-value"><?= $userStats['total'] ?></div></div>
    <div class="card"><h3>Masse salariale</h3><div class="stat-value" style="font-size:1rem"><?= format_money($massSalary) ?></div></div>
    <div class="card"><h3>Taux présence</h3><div class="stat-value"><?= $attendance['total'] ? round($attendance['present']/$attendance['total']*100) : 0 ?>%</div></div>
    <div class="card"><h3>Échecs login (24h)</h3><div class="stat-value" style="color:var(--danger)"><?= (int)$loginFails ?></div></div>
</div>
<div class="card" style="margin-top:1.5rem">
    <h3>Répartition par rôle</h3>
    <ul><?php foreach ($userStats['by_role'] as $r): ?>
    <li><?= e($r['name']) ?> : <?= (int)$r['count'] ?></li>
    <?php endforeach; ?></ul>
</div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
