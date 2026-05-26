<?php
require_once __DIR__ . '/includes/bootstrap.php';
Middleware::requireGuest();
$message = null;
$tokenLink = null;
if (is_post()) {
    Middleware::validateCsrf();
    $result = Auth::requestPasswordReset((string) post('email', ''));
    $message = $result['message'];
    if (!empty($result['token'])) {
        $tokenLink = base_url('reset-password.php?token=' . urlencode($result['token']));
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié — WorkFlowRH</title>
    <link rel="stylesheet" href="<?= asset_url('css/main.css') ?>">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <h1>Réinitialisation</h1>
            <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
            <?php if ($tokenLink): ?>
                <p class="auth-demo">Mode local — lien de réinitialisation :<br><a href="<?= e($tokenLink) ?>"><?= e($tokenLink) ?></a></p>
            <?php endif; ?>
            <form method="POST"><?= Security::csrfField() ?>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Envoyer le lien</button>
            </form>
            <p><a href="<?= base_url('login.php') ?>">Retour connexion</a></p>
        </div>
    </div>
</body>
</html>
