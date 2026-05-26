<?php
/**
 * Script d'installation — exécuter une fois : http://localhost/WorkFlowRH/install.php
 */
require_once __DIR__ . '/includes/bootstrap.php';

header('Content-Type: text/html; charset=utf-8');
echo '<h1>WorkFlowRH — Installation</h1>';

try {
    $dbConfig = require __DIR__ . '/includes/config/database.php';
    $pdo = new PDO(
        'mysql:host=' . $dbConfig['host'] . ';port=' . $dbConfig['port'] . ';charset=' . $dbConfig['charset'],
        $dbConfig['username'],
        $dbConfig['password'],
        $dbConfig['options']
    );
    echo '<p>✓ Connexion MySQL OK</p>';

    $sql = file_get_contents(__DIR__ . '/database/schema.sql');
    $delimiter = ';';
    $buffer = '';
    $statements = [];
    foreach (preg_split('/\R/', $sql) as $line) {
        $trim = trim($line);
        if ($trim === '' || str_starts_with($trim, '--')) {
            continue;
        }
        if (stripos($trim, 'DELIMITER ') === 0) {
            $delimiter = trim(substr($trim, 10));
            continue;
        }
        $buffer .= $line . "\n";
        if (str_ends_with(rtrim($line), $delimiter)) {
            $statements[] = substr(rtrim($buffer), 0, -strlen($delimiter));
            $buffer = '';
        }
    }
    foreach (array_filter(array_map('trim', $statements)) as $stmt) {
        if ($stmt === '' || str_starts_with($stmt, '--')) continue;
        if (preg_match('/^(USE|CREATE DATABASE)/i', $stmt)) {
            try { $pdo->exec($stmt); } catch (Throwable $e) { /* ignore */ }
            continue;
        }
        try {
            $pdo->exec($stmt);
        } catch (Throwable $e) {
            if (strpos($e->getMessage(), 'already exists') === false && strpos($e->getMessage(), 'Duplicate') === false) {
                echo '<p style="color:orange">⚠ ' . htmlspecialchars($e->getMessage()) . '</p>';
            }
        }
    }
    echo '<p>✓ Schéma importé</p>';

    $password = 'Admin@2026';
    $hash = Security::hashPassword($password);
    $pdo->prepare('UPDATE users SET password_hash = ? WHERE id <= 4')->execute([$hash]);
    echo '<p>✓ Mots de passe mis à jour (Admin@2026 pour tous les comptes démo)</p>';

    foreach (['uploads', 'uploads/contracts', 'uploads/documents', 'uploads/payslips', 'uploads/avatars'] as $dir) {
        $path = __DIR__ . '/' . $dir;
        if (!is_dir($path)) mkdir($path, 0755, true);
    }
    echo '<p>✓ Dossiers uploads créés</p>';
    echo '<p><strong>Installation terminée.</strong> <a href="login.php">Se connecter</a></p>';
    echo '<p>Comptes : superadmin@workflowrh.local, admin.rh@workflowrh.local, manager@workflowrh.local, employe@workflowrh.local</p>';
} catch (Throwable $e) {
    echo '<p style="color:red">Erreur : ' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<p>Vérifiez includes/config/database.php et que MySQL est démarré dans XAMPP.</p>';
}
