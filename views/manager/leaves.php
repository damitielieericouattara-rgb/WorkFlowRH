<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['manager', 'super_admin', 'admin_rh']);
$pageTitle = 'Validation congés';
$deptId = Session::get('user_department_id');
$leaves = LeaveModel::list(['department_id' => $deptId, 'status' => 'pending']);
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="table-wrap"><table>
    <thead><tr><th>Employé</th><th>Type</th><th>Période</th><th>Jours</th><th>Motif</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($leaves as $l): ?>
    <tr>
        <td><?= e($l['first_name'].' '.$l['last_name']) ?></td>
        <td><?= e($l['leave_type_name']) ?></td>
        <td><?= format_date($l['start_date']) ?> — <?= format_date($l['end_date']) ?></td>
        <td><?= e((string)$l['days_count']) ?></td>
        <td><?= e(substr($l['reason'] ?? '', 0, 50)) ?></td>
        <td>
            <form action="<?= base_url('controllers/actions.php') ?>" method="POST" style="display:inline">
                <?= Security::csrfField() ?><input type="hidden" name="action" value="leave_manager">
                <input type="hidden" name="leave_id" value="<?= $l['id'] ?>">
                <input type="hidden" name="approve" value="1">
                <button class="btn btn-sm btn-success">Approuver</button>
            </form>
            <form action="<?= base_url('controllers/actions.php') ?>" method="POST" style="display:inline">
                <?= Security::csrfField() ?><input type="hidden" name="action" value="leave_manager">
                <input type="hidden" name="leave_id" value="<?= $l['id'] ?>">
                <input type="hidden" name="approve" value="0">
                <button class="btn btn-sm btn-danger">Refuser</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
