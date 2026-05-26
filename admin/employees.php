<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['super_admin', 'admin_rh']);
if (is_post()) {
    Middleware::validateCsrf();
    Employee::create($_POST);
    Session::flash('success', 'Employé créé avec succès.');
    redirect(base_url('admin/employees.php'));
}
$pageTitle = 'Employés';
$employees = Employee::all();
$departments = Employee::departments();
$roles = UserModel::roles();
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<div class="page-header"><h1>Employés</h1><button class="btn btn-primary" data-modal="employeeModal">Ajouter</button></div>
<div class="table-wrap"><table data-searchable><thead><tr><th>Matricule</th><th>Nom</th><th>Poste</th><th>Département</th><th>Salaire</th><th>Statut</th></tr></thead><tbody>
<?php foreach ($employees as $e): ?>
<tr><td><?= e($e['employee_number']) ?></td><td><?= e($e['first_name'].' '.$e['last_name']) ?><br><small><?= e($e['email']) ?></small></td><td><?= e($e['job_title']) ?></td><td><?= e($e['department_name']) ?></td><td><?= format_money((float)$e['base_salary']) ?></td><td><span class="badge <?= $e['is_active'] ? 'badge-success' : 'badge-danger' ?>"><?= $e['is_active'] ? 'Actif' : 'Inactif' ?></span></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<div class="modal-overlay hidden" id="employeeModal"><form method="post" class="modal"><?= Security::csrfField() ?><div class="modal-header"><h2>Nouvel employé</h2><button type="button" data-close>&times;</button></div><div class="modal-body grid grid-2">
<div><label>Prénom</label><input name="first_name" required></div><div><label>Nom</label><input name="last_name" required></div>
<div><label>Email</label><input type="email" name="email" required></div><div><label>Téléphone</label><input name="phone"></div>
<div><label>Matricule</label><input name="employee_number" required></div><div><label>Mot de passe initial</label><input name="password" value="Admin@2026"></div>
<div><label>Rôle</label><select name="role_id"><?php foreach ($roles as $r): ?><option value="<?= $r['id'] ?>"><?= e($r['name']) ?></option><?php endforeach; ?></select></div>
<div><label>Département</label><select name="department_id"><?php foreach ($departments as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['name']) ?></option><?php endforeach; ?></select></div>
<div><label>Poste</label><input name="job_title"></div><div><label>Date embauche</label><input type="date" name="hire_date" value="<?= date('Y-m-d') ?>"></div>
<div><label>Salaire base</label><input type="number" name="base_salary" min="0" step="1000"></div>
</div><div class="modal-footer"><button type="button" class="btn btn-outline" data-close>Annuler</button><button class="btn btn-primary">Créer</button></div></form></div>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
