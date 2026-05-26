<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['admin_rh', 'super_admin']);
$pageTitle = 'Présences';
$report = AttendanceModel::report([
    'from' => get('from', date('Y-m-01')),
    'to' => get('to', date('Y-m-d')),
    'user_id' => get('user_id') ?: null,
]);
$users = UserModel::all(['is_active' => 1]);
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<form class="filters card" method="GET">
    <div class="form-group"><label>Employé</label><select name="user_id"><option value="">Tous</option>
    <?php foreach ($users as $u): ?><option value="<?= $u['id'] ?>" <?= get('user_id')==$u['id']?'selected':'' ?>><?= e($u['first_name'].' '.$u['last_name']) ?></option><?php endforeach; ?>
    </select></div>
    <div class="form-group"><label>Du</label><input type="date" name="from" value="<?= e(get('from', date('Y-m-01'))) ?>"></div>
    <div class="form-group"><label>Au</label><input type="date" name="to" value="<?= e(get('to', date('Y-m-d'))) ?>"></div>
    <button class="btn btn-primary">Filtrer</button>
    <a href="<?= base_url('exports/attendance.php?'.http_build_query($_GET)) ?>" class="btn btn-outline">Export CSV</a>
</form>
<div class="table-wrap" style="margin-top:1rem"><table>
    <thead><tr><th>Employé</th><th>Département</th><th>Date</th><th>Entrée</th><th>Sortie</th><th>Retard</th><th>HS (min)</th></tr></thead>
    <tbody><?php foreach ($report as $r): ?><tr>
        <td><?= e($r['first_name'].' '.$r['last_name']) ?></td>
        <td><?= e($r['department_name'] ?? '') ?></td>
        <td><?= format_date($r['work_date']) ?></td>
        <td><?= $r['check_in'] ? date('H:i', strtotime($r['check_in'])) : '—' ?></td>
        <td><?= $r['check_out'] ? date('H:i', strtotime($r['check_out'])) : '—' ?></td>
        <td><?= $r['is_late'] ? $r['late_minutes'].' min' : '—' ?></td>
        <td><?= (int)$r['overtime_minutes'] ?></td>
    </tr><?php endforeach; ?></tbody>
</table></div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
