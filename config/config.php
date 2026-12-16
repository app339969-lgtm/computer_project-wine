<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

define('ROOT_PATH', dirname(__DIR__));

// Auto-detect BASE_URL relative to document root (works in /computer-department/ or root /)
$docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
$appRoot = str_replace('\\', '/', realpath(ROOT_PATH) ?: '');
$basePath = '';
if ($docRoot !== '' && str_starts_with($appRoot, $docRoot)) {
    $basePath = rtrim(substr($appRoot, strlen($docRoot)), '/');
}
define('BASE_URL', $basePath);

define('SITE_NAME', 'แผนกวิชาคอมพิวเตอร์ วิทยาลัยเทคนิคนางรอง');
define('SITE_SUBTITLE', 'Nangrong Technical College');
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('MAX_UPLOAD_SIZE', 3 * 1024 * 1024); // 3 MB
define('ALLOWED_IMAGE_MIMES', [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'image/gif'  => 'gif',
]);
