<?php
require_once __DIR__ . '/includes/bootstrap.php';
Middleware::requireGuest();
$token = get('token', '');
$error = null;
if (is_post()) {
    Middleware::validateCsrf();
    $result = Auth::resetPassword((string) post('token', $token), (string) post('password', ''));
    if ($result['success']) {
        Session::flash('success', $result['message']);
        redirect(base_url('login.php'));
    }
    $error = $result['message'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau mot de passe — WorkFlowRH</title>
    <link rel="stylesheet" href="<?= asset_url('css/main.css') ?>">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <h1>Nouveau mot de passe</h1>
            <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
            <form method="POST"><?= Security::csrfField() ?>
                <input type="hidden" name="token" value="<?= e($token) ?>">
                <div class="form-group">
                    <label>Nouveau mot de passe (min. 8 car.)</label>
                    <input type="password" name="password" required minlength="8">
                </div>
                <div class="form-group">
                    <label>Confirmer</label>
                    <input type="password" name="password_confirm" required minlength="8">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Enregistrer</button>
            </form>
        </div>
    </div>
    <script src="<?= asset_url('js/app.js') ?>"></script>
</body>
</html>
