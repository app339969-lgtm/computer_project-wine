<?php
declare(strict_types=1);

/**
 * Vercel Serverless Front-Controller Router
 * Maps incoming requests to the corresponding PHP file in the project root.
 */

$rootDir = dirname(__DIR__);
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($requestUri, PHP_URL_PATH) ?: '/';
$path = '/' . ltrim($path, '/');

if ($path === '/' || $path === '') {
    $path = '/index.php';
} elseif ($path === '/admin' || $path === '/admin/') {
    $path = '/admin/index.php';
}

$allowedRoutes = [
    '/index.php'                    => '/index.php',
    '/about.php'                    => '/about.php',
    '/curriculum.php'               => '/curriculum.php',
    '/teachers.php'                 => '/teachers.php',
    '/news.php'                     => '/news.php',
    '/news_detail.php'              => '/news_detail.php',
    '/contact.php'                  => '/contact.php',
    '/admin/login.php'              => '/admin/login.php',
    '/admin/logout.php'             => '/admin/logout.php',
    '/admin/index.php'              => '/admin/index.php',
    '/admin/news.php'               => '/admin/news.php',
    '/admin/teachers.php'           => '/admin/teachers.php',
    '/admin/curriculum.php'         => '/admin/curriculum.php',
    '/admin/contacts.php'           => '/admin/contacts.php',
    '/backend/contact_submit.php'   => '/backend/contact_submit.php',
    '/backend/news_handler.php'     => '/backend/news_handler.php',
    '/backend/teacher_handler.php'  => '/backend/teacher_handler.php',
    '/backend/curriculum_handler.php' => '/backend/curriculum_handler.php',
];

if (!isset($allowedRoutes[$path])) {
    http_response_code(404);
    echo '404 Not Found';
    exit;
}

$targetFile = $rootDir . $allowedRoutes[$path];
if (!is_file($targetFile)) {
    http_response_code(404);
    echo '404 Not Found';
    exit;
}

$_SERVER['PHP_SELF'] = $allowedRoutes[$path];
require $targetFile;
