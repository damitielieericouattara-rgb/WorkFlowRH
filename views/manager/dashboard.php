<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['manager', 'super_admin', 'admin_rh']);
$pageTitle = 'Tableau de bord Manager';
$deptId = Session::get('user_department_id');
$stats = AttendanceModel::todayStats($deptId ? (int)$deptId : null);
$team = UserModel::teamMembers((int) user_id());
$pendingLeaves = LeaveModel::list(['department_id' => $deptId, 'status' => 'pending']);
require dirname(__DIR__) . '/partials/layout_start.php';
$extraScripts = ['charts.js'];
?>
<div class="grid grid-4">
    <div class="card"><h3>Présents aujourd'hui</h3><div class="stat-value"><?= $stats['present'] ?>/<?= $stats['total'] ?></div></div>
    <div class="card"><h3>Retards</h3><div class="stat-value" style="color:var(--warning)"><?= $stats['late'] ?></div></div>
    <div class="card"><h3>Absents</h3><div class="stat-value" style="color:var(--danger)"><?= $stats['absent'] ?></div></div>
    <div class="card"><h3>Congés à valider</h3><div class="stat-value"><?= count($pendingLeaves) ?></div></div>
</div>
<div class="grid grid-2" style="margin-top:1.5rem">
    <div class="card">
        <h3>Présence équipe</h3>
        <div class="chart-container"><div class="chart-bar" id="teamChart"
            data-values="<?= $stats['present'] ?>,<?= $stats['late'] ?>,<?= $stats['absent'] ?>"
            data-labels="Présents,Retards,Absents"></div></div>
    </div>
    <div class="card">
        <h3>Mon équipe (<?= count($team) ?>)</h3>
        <div class="table-wrap"><table>
            <thead><tr><th>Nom</th><th>Poste</th></tr></thead>
            <tbody><?php foreach ($team as $m): ?>
            <tr><td><?= e($m['first_name'].' '.$m['last_name']) ?></td><td><?= e($m['job_title'] ?? '') ?></td></tr>
            <?php endforeach; ?></tbody>
        </table></div>
    </div>
</div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
