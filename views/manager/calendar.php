<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['manager', 'super_admin', 'admin_rh']);
$pageTitle = 'Calendrier congés';
$deptId = (int) Session::get('user_department_id');
$year = (int) get('year', date('Y'));
$month = (int) get('month', date('n'));
$leaves = LeaveModel::calendar($deptId, $year, $month);
$extraScripts = ['calendar.js'];
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="page-header">
    <form class="filters" method="GET">
        <select name="month"><?php foreach (months_list() as $n=>$name): ?>
        <option value="<?= $n ?>" <?= $month==$n?'selected':'' ?>><?= $name ?></option><?php endforeach; ?></select>
        <input type="number" name="year" value="<?= $year ?>" min="2020" max="2030">
        <button class="btn btn-primary">Afficher</button>
    </form>
</div>
<div class="card">
    <div class="calendar-grid" id="leaveCalendar" data-leaves='<?= e(json_encode($leaves)) ?>' data-year="<?= $year ?>" data-month="<?= $month ?>">
        <div class="cal-header">Lun</div><div class="cal-header">Mar</div><div class="cal-header">Mer</div>
        <div class="cal-header">Jeu</div><div class="cal-header">Ven</div><div class="cal-header">Sam</div><div class="cal-header">Dim</div>
    </div>
    <ul style="margin-top:1.5rem"><?php foreach ($leaves as $l): ?>
    <li><span style="color:<?= e($l['color']) ?>">●</span> <?= e($l['first_name'].' '.$l['last_name']) ?> — <?= e($l['type_name']) ?> (<?= format_date($l['start_date']) ?> - <?= format_date($l['end_date']) ?>)</li>
    <?php endforeach; ?></ul>
</div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
