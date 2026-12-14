<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

define('SITE_NAME', 'แผนกวิชาคอมพิวเตอร์');
define('SITE_SUBTITLE', 'Computer Department');
define('DEPARTMENT_EMAIL', 'computer@college.ac.th');
define('DEPARTMENT_PHONE', '02-123-4567');
define('DEPARTMENT_ADDRESS', 'อาคารเทคโนโลยีสารสนเทศ ชั้น 2 วิทยาลัยเทคนิคตัวอย่าง 123 ถ.พหลโยธิน กรุงเทพฯ 10900');

define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_BASE_PATH', ROOT_PATH . '/assets/uploads');
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024); // 2 MB
define('ALLOWED_IMAGE_MIMES', [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
]);
