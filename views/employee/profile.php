<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireAuth();
$pageTitle = 'Mon profil';
$user = Auth::user();
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="card" style="max-width:600px">
    <form action="<?= base_url('controllers/actions.php') ?>" method="POST">
        <?= Security::csrfField() ?>
        <input type="hidden" name="action" value="profile_update">
        <div class="grid grid-2">
            <div class="form-group"><label>Prénom</label><input name="first_name" value="<?= e($user['first_name']) ?>" required></div>
            <div class="form-group"><label>Nom</label><input name="last_name" value="<?= e($user['last_name']) ?>" required></div>
        </div>
        <div class="form-group"><label>Téléphone</label><input name="phone" value="<?= e($user['phone'] ?? '') ?>"></div>
        <div class="form-group"><label>Adresse</label><input name="address" value="<?= e($user['address'] ?? '') ?>"></div>
        <div class="form-group"><label>Ville</label><input name="city" value="<?= e($user['city'] ?? '') ?>"></div>
        <div class="form-group"><label>Nouveau mot de passe (optionnel)</label><input type="password" name="password" minlength="8"></div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
