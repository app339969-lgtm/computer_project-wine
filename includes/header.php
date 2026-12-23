<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? SITE_NAME;
$pdo = getDB();
$deptHeader = $pdo->query('SELECT department_name, logo FROM department_info LIMIT 1')->fetch() ?: [
    'department_name' => SITE_NAME,
    'logo' => 'assets/images/logo.png',
];
$contactHeader = $pdo->query('SELECT * FROM contacts LIMIT 1')->fetch() ?: [
    'address' => '-',
    'phone' => '-',
    'email' => '-',
    'facebook' => '',
    'line' => '',
    'map_url' => '',
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | <?= e($deptHeader['department_name']) ?></title>
    <link rel="icon" type="image/png" href="<?= e(url(($deptHeader['logo'] ?: 'assets/images/logo.png') . '?v=2')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Noto+Sans+Thai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= e(url('assets/css/style.css?v=15')) ?>" rel="stylesheet">
    <link href="<?= e(url('assets/css/responsive.css')) ?>" rel="stylesheet">
    <script>
        (function () {
            try {
                var t = localStorage.getItem('cd_theme') || 'light';
                document.documentElement.setAttribute('data-theme', t);
                document.documentElement.setAttribute('data-bs-theme', t);
                if (!sessionStorage.getItem('cd_intro_seen')) {
                    document.documentElement.classList.add('cd-intro-active');
                }
            } catch (e) {}
        })();
    </script>
</head>
<body>
<div id="cdIntroSplash" class="cd-intro-splash" aria-hidden="true">
    <div class="cd-intro-curtain cd-intro-curtain-left"></div>
    <div class="cd-intro-curtain cd-intro-curtain-right"></div>
    <div class="cd-intro-seam"></div>
    <div class="cd-intro-inner">
        <div class="cd-intro-logo-card">
            <img src="<?= e(url('assets/images/intro-logo.jpg')) ?>" alt="<?= e($deptHeader['department_name'] ?? SITE_NAME) ?>" class="cd-intro-logo-img">
        </div>
        <h2 class="cd-intro-title"><?= e($deptHeader['department_name'] ?? SITE_NAME) ?></h2>
        <p class="cd-intro-subtitle"><?= e(SITE_SUBTITLE) ?></p>
        <div class="cd-intro-bar"><span></span></div>
    </div>
</div>
<?php require __DIR__ . '/navbar.php'; ?>
<main>
