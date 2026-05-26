<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['admin_rh', 'super_admin']);
$pageTitle = 'Gestion employés';
$employees = UserModel::all(['search' => get('q')]);
$roles = Database::fetchAll('SELECT * FROM roles ORDER BY level DESC');
$departments = Database::fetchAll('SELECT * FROM departments WHERE is_active = 1');
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="page-header">
    <form class="filters" method="GET">
        <input type="search" name="q" placeholder="Rechercher..." value="<?= e(get('q','')) ?>">
        <button class="btn btn-primary">Rechercher</button>
    </form>
    <button class="btn btn-primary" onclick="document.getElementById('userModal').classList.remove('hidden')">+ Employé</button>
</div>
<div class="table-wrap"><table>
    <thead><tr><th>Matricule</th><th>Nom</th><th>Email</th><th>Rôle</th><th>Département</th><th>Poste</th><th>Statut</th><th></th></tr></thead>
    <tbody><?php foreach ($employees as $e): ?>
    <tr>
        <td><?= e($e['employee_number'] ?? '') ?></td>
        <td><?= e($e['first_name'].' '.$e['last_name']) ?></td>
        <td><?= e($e['email']) ?></td>
        <td><?= e($e['role_name']) ?></td>
        <td><?= e($e['department_name'] ?? '') ?></td>
        <td><?= e($e['job_title'] ?? '') ?></td>
        <td><span class="badge <?= $e['is_active']?'badge-success':'badge-danger' ?>"><?= $e['is_active']?'Actif':'Inactif' ?></span></td>
        <td>
            <form method="POST" action="<?= base_url('controllers/actions.php') ?>" style="display:inline">
                <?= Security::csrfField() ?><input type="hidden" name="action" value="user_toggle">
                <input type="hidden" name="user_id" value="<?= $e['id'] ?>">
                <button class="btn btn-sm btn-outline"><?= $e['is_active']?'Désactiver':'Activer' ?></button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?></tbody>
</table></div>

<div id="userModal" class="modal-overlay hidden">
    <div class="modal">
        <div class="modal-header"><h3>Nouvel employé</h3><button onclick="this.closest('.modal-overlay').classList.add('hidden')">✕</button></div>
        <form action="<?= base_url('controllers/actions.php') ?>" method="POST">
            <?= Security::csrfField() ?><input type="hidden" name="action" value="user_create">
            <div class="modal-body grid grid-2">
                <div class="form-group"><label>Prénom</label><input name="first_name" required></div>
                <div class="form-group"><label>Nom</label><input name="last_name" required></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
                <div class="form-group"><label>Mot de passe</label><input type="password" name="password" required minlength="8"></div>
                <div class="form-group"><label>Rôle</label><select name="role_id"><?php foreach ($roles as $r): ?><option value="<?= $r['id'] ?>"><?= e($r['name']) ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label>Département</label><select name="department_id"><option value="">—</option><?php foreach ($departments as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['name']) ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label>Matricule</label><input name="employee_number"></div>
                <div class="form-group"><label>Date embauche</label><input type="date" name="hire_date" value="<?= date('Y-m-d') ?>"></div>
                <div class="form-group"><label>Poste</label><input name="job_title"></div>
                <div class="form-group"><label>Salaire base</label><input type="number" name="base_salary" value="0"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Créer</button></div>
        </form>
    </div>
</div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
