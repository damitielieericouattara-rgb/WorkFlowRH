<?php
declare(strict_types=1);

define('WFRH_ROOT', dirname(__DIR__));

require_once WFRH_ROOT . '/includes/Database.php';
require_once WFRH_ROOT . '/includes/Security.php';
require_once WFRH_ROOT . '/includes/Session.php';
require_once WFRH_ROOT . '/includes/Auth.php';
require_once WFRH_ROOT . '/includes/Middleware.php';
require_once WFRH_ROOT . '/includes/helpers.php';
require_once WFRH_ROOT . '/includes/PdfGenerator.php';

// Autoload models & controllers
spl_autoload_register(function (string $class): void {
    $paths = [
        WFRH_ROOT . '/models/' . $class . '.php',
        WFRH_ROOT . '/controllers/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Créer dossiers uploads
$app = require WFRH_ROOT . '/includes/config/app.php';
foreach ($app['paths'] as $key => $path) {
    if ($key !== 'root' && !is_dir($path)) {
        mkdir($path, 0755, true);
    }
}
