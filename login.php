<?php
require_once __DIR__ . '/includes/bootstrap.php';

Middleware::requireGuest();

$error = Session::flash('error');
$success = Session::flash('success');

if (is_post()) {
    Middleware::validateCsrf();
    try {
        $result = Auth::attempt(
            (string) post('email', ''),
            (string) post('password', ''),
            post('remember') === '1'
        );
        if ($result['success']) {
            redirect(dashboard_route());
        }
        $error = $result['message'];
    } catch (Throwable $e) {
        $error = 'Base de données indisponible. Démarrez MySQL puis importez database/schema.sql.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — WorkFlowRH</title>
    <link rel="stylesheet" href="<?= asset_url('css/main.css') ?>">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-brand">
                <div class="brand-icon">WF</div>
                <h1>WorkFlowRH</h1>
                <p>Gestion RH & Présence</p>
            </div>
            <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
            <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
            <form method="POST" action="" class="auth-form">
                <?= Security::csrfField() ?>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required autocomplete="email" placeholder="votre@email.com">
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                </div>
                <div class="form-row">
                    <label class="checkbox">
                        <input type="checkbox" name="remember" value="1"> Se souvenir de moi
                    </label>
                    <a href="<?= base_url('forgot-password.php') ?>">Mot de passe oublié ?</a>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
            </form>
            <p class="auth-demo">Démo : superadmin@workflowrh.local / Admin@2026</p>
        </div>
    </div>
    <script src="<?= asset_url('js/app.js') ?>"></script>
</body>
</html>
