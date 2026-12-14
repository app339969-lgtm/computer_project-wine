<?php
declare(strict_types=1);

$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$pageTitle = $pageTitle ?? SITE_NAME;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Noto+Sans+Thai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>
<?php if (!isDbConnected()): ?>
    <div class="bg-warning text-dark text-center py-1 px-3 small fw-semibold">
        <i class="bi bi-database-exclamation me-1"></i>
        Demo Mode: ยังไม่ได้เชื่อมต่อฐานข้อมูล MySQL (กำลังแสดงข้อมูลตัวอย่าง)
    </div>
<?php endif; ?>

<nav class="navbar navbar-expand-lg navbar-dark cd-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="/index.php">
            <span class="cd-brand-badge"><i class="bi bi-cpu-fill"></i></span>
            <span>
                <span class="d-block lh-1"><?= e(SITE_NAME) ?></span>
                <small class="fw-normal text-warning" style="font-size: 0.72rem;"><?= e(SITE_SUBTITLE) ?></small>
            </span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 mt-3 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="/index.php">หน้าแรก</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'about.php' ? 'active' : '' ?>" href="/about.php">เกี่ยวกับแผนก</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'curriculum.php' ? 'active' : '' ?>" href="/curriculum.php">หลักสูตร</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'teachers.php' ? 'active' : '' ?>" href="/teachers.php">บุคลากร</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= in_array($currentPage, ['news.php', 'news_detail.php'], true) ? 'active' : '' ?>" href="/news.php">ข่าวประชาสัมพันธ์</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'contact.php' ? 'active' : '' ?>" href="/contact.php">ติดต่อแผนก</a>
                </li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a class="btn btn-cd-accent btn-sm" href="/admin/login.php">
                        <i class="bi bi-shield-lock me-1"></i>Admin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<main>
