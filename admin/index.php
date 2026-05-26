<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['super_admin', 'admin_rh']);
$pageTitle = role_slug() === 'super_admin' ? 'Super Admin' : 'Administration RH';
$stats = UserModel::stats();
$attendance = AttendanceModel::stats();
$leaves = LeaveModel::all();
$contracts = ContractModel::expiringSoon();
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<section class="grid grid-4">
  <article class="card"><h3>Effectif actif</h3><div class="stat-value"><?= $stats['active'] ?></div><p class="stat-change"><?= $stats['departments'] ?> départements</p></article>
  <article class="card"><h3>Présents aujourd’hui</h3><div class="stat-value"><?= $attendance['present_today'] ?></div><p class="stat-change"><?= $attendance['late_today'] ?> retard(s)</p></article>
  <article class="card"><h3>Demandes congés</h3><div class="stat-value"><?= count($leaves) ?></div><p class="stat-change">Circuit manager + RH</p></article>
  <article class="card"><h3>Contrats à surveiller</h3><div class="stat-value"><?= count($contracts) ?></div><p class="stat-change">45 prochains jours</p></article>
</section>
<section class="grid grid-2 mt">
  <article class="card">
    <h2>Présences du jour</h2>
    <div class="table-wrap"><table><thead><tr><th>Employé</th><th>Entrée</th><th>Sortie</th><th>Statut</th></tr></thead><tbody>
      <?php foreach (AttendanceModel::today() as $row): ?>
      <tr><td><?= e($row['first_name'].' '.$row['last_name']) ?></td><td><?= format_datetime($row['check_in']) ?></td><td><?= format_datetime($row['check_out']) ?></td><td><span class="badge <?= $row['is_late'] ? 'badge-warning' : 'badge-success' ?>"><?= $row['is_late'] ? 'Retard' : 'Présent' ?></span></td></tr>
      <?php endforeach; ?>
    </tbody></table></div>
  </article>
  <article class="card">
    <h2>Congés récents</h2>
    <div class="table-wrap"><table><thead><tr><th>Employé</th><th>Période</th><th>Statut</th></tr></thead><tbody>
      <?php foreach (array_slice($leaves, 0, 8) as $row): ?>
      <tr><td><?= e($row['first_name'].' '.$row['last_name']) ?></td><td><?= format_date($row['start_date']) ?> - <?= format_date($row['end_date']) ?></td><td><span class="badge badge-info"><?= e($row['status']) ?></span></td></tr>
      <?php endforeach; ?>
    </tbody></table></div>
  </article>
</section>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
