<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['manager', 'super_admin', 'admin_rh']);
$pageTitle = 'Présences équipe';
$deptId = Session::get('user_department_id');
$report = AttendanceModel::report([
    'from' => get('from', date('Y-m-01')),
    'to' => get('to', date('Y-m-d')),
    'department_id' => $deptId,
]);
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<form class="filters card" method="GET">
    <div class="form-group"><label>Du</label><input type="date" name="from" value="<?= e(get('from', date('Y-m-01'))) ?>"></div>
    <div class="form-group"><label>Au</label><input type="date" name="to" value="<?= e(get('to', date('Y-m-d'))) ?>"></div>
    <button class="btn btn-primary">Filtrer</button>
    <a href="<?= base_url('exports/attendance.php?from='.get('from',date('Y-m-01')).'&to='.get('to',date('Y-m-d')).'&department_id='.$deptId) ?>" class="btn btn-outline">Export CSV</a>
</form>
<div class="table-wrap" style="margin-top:1rem"><table>
    <thead><tr><th>Employé</th><th>Date</th><th>Entrée</th><th>Sortie</th><th>Retard</th><th>HS</th></tr></thead>
    <tbody><?php foreach ($report as $r): ?>
    <tr>
        <td><?= e($r['first_name'].' '.$r['last_name']) ?></td>
        <td><?= format_date($r['work_date']) ?></td>
        <td><?= $r['check_in'] ? date('H:i', strtotime($r['check_in'])) : '—' ?></td>
        <td><?= $r['check_out'] ? date('H:i', strtotime($r['check_out'])) : '—' ?></td>
        <td><?= $r['is_late'] ? '<span class="badge badge-warning">'.$r['late_minutes'].' min</span>' : '—' ?></td>
        <td><?= $r['overtime_minutes'] ? floor($r['overtime_minutes']/60).'h' : '—' ?></td>
    </tr>
    <?php endforeach; ?></tbody>
</table></div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
