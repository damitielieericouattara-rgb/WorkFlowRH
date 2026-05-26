<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['admin_rh', 'super_admin']);
$pageTitle = 'Congés — Validation RH';
$leaves = LeaveModel::list(['status' => 'manager_approved']);
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="table-wrap"><table>
    <thead><tr><th>Employé</th><th>Type</th><th>Période</th><th>Jours</th><th>Manager</th><th>Actions</th></tr></thead>
    <tbody><?php foreach ($leaves as $l): ?>
    <tr>
        <td><?= e($l['first_name'].' '.$l['last_name']) ?></td>
        <td><?= e($l['leave_type_name']) ?></td>
        <td><?= format_date($l['start_date']) ?> — <?= format_date($l['end_date']) ?></td>
        <td><?= e((string)$l['days_count']) ?></td>
        <td><?= $l['manager_action_at'] ? format_datetime($l['manager_action_at']) : '—' ?></td>
        <td>
            <form method="POST" action="<?= base_url('controllers/actions.php') ?>" style="display:inline"><?= Security::csrfField() ?>
            <input type="hidden" name="action" value="leave_hr"><input type="hidden" name="leave_id" value="<?= $l['id'] ?>">
            <input type="hidden" name="approve" value="1"><button class="btn btn-sm btn-success">Valider RH</button></form>
            <form method="POST" action="<?= base_url('controllers/actions.php') ?>" style="display:inline"><?= Security::csrfField() ?>
            <input type="hidden" name="action" value="leave_hr"><input type="hidden" name="leave_id" value="<?= $l['id'] ?>">
            <input type="hidden" name="approve" value="0"><button class="btn btn-sm btn-danger">Refuser</button></form>
            <?php if ($l['status']==='hr_approved'): ?>
            <a href="<?= base_url('exports/leave_doc.php?id='.$l['id']) ?>" target="_blank" class="btn btn-sm btn-outline">PDF</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?></tbody>
</table></div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
