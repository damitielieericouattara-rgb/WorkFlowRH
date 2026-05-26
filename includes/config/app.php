<?php
/**
 * Configuration application WorkFlowRH
 */
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$rootPath = dirname(__DIR__, 2);
$basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$basePath = rtrim(preg_replace('#/(includes|api|controllers).*$#', '', $basePath), '/');
if ($basePath === '' || $basePath === '/') {
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $basePath = ($docRoot && realpath($rootPath) === $docRoot) ? '' : '/WorkFlowRH';
}

return [
    'name'          => 'WorkFlowRH',
    'version'       => '1.0.0',
    'env'           => getenv('APP_ENV') ?: 'local',
    'debug'         => (getenv('APP_DEBUG') ?: 'true') === 'true',
    'url'           => $protocol . '://' . $host . $basePath,
    'base_path'     => $basePath,
    'timezone'      => 'Africa/Abidjan',
    'locale'        => 'fr_FR',
    'session_name'  => 'WFRH_SESSION',
    'csrf_token_name' => '_csrf_token',
    'upload_max_mb' => 10,
    'allowed_upload' => ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'],
    'paths' => [
        'root'      => $rootPath,
        'uploads'   => $rootPath . '/uploads',
        'contracts' => $rootPath . '/uploads/contracts',
        'documents' => $rootPath . '/uploads/documents',
        'payslips'  => $rootPath . '/uploads/payslips',
        'avatars'   => $rootPath . '/uploads/avatars',
    ],
];
