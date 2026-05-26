<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['manager']);
$pageTitle = 'Calendrier équipe';
$leaves = LeaveModel::all((int)Session::get('user_department_id'));
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<h1>Calendrier des congés</h1><div class="calendar-grid"><?php foreach (['Lun','Mar','Mer','Jeu','Ven','Sam','Dim'] as $d): ?><div class="cal-header"><?= $d ?></div><?php endforeach; ?><?php for ($i=1;$i<=35;$i++): ?><div class="cal-day <?= $i % 9 === 0 ? 'has-leave' : '' ?>"><?= $i <= 31 ? $i : '' ?></div><?php endfor; ?></div>
<section class="card mt"><h2>Demandes planifiées</h2><?php foreach ($leaves as $l): ?><p><?= e($l['first_name'].' '.$l['last_name']) ?> : <?= format_date($l['start_date']) ?> - <?= format_date($l['end_date']) ?></p><?php endforeach; ?></section>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
