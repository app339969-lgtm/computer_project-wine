<?php
declare(strict_types=1);

$currentAdminPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$adminTitle = $adminTitle ?? 'Admin Dashboard';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($adminTitle) ?> | ระบบผู้ดูแล <?= e(SITE_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Noto+Sans+Thai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-lg-3 col-xl-2 admin-sidebar p-3 d-flex flex-column">
            <a href="/admin/index.php" class="d-flex align-items-center gap-2 text-white text-decoration-none mb-4 px-2 pt-2">
                <span class="cd-brand-badge"><i class="bi bi-shield-check"></i></span>
                <div>
                    <div class="fw-bold lh-1">Admin Panel</div>
                    <small class="text-warning"><?= e(SITE_NAME) ?></small>
                </div>
            </a>

            <ul class="nav flex-column flex-grow-1">
                <li class="nav-item">
                    <a class="nav-link <?= $currentAdminPage === 'index.php' ? 'active' : '' ?>" href="/admin/index.php">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentAdminPage === 'news.php' ? 'active' : '' ?>" href="/admin/news.php">
                        <i class="bi bi-newspaper me-2"></i>จัดการข่าวสาร
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentAdminPage === 'teachers.php' ? 'active' : '' ?>" href="/admin/teachers.php">
                        <i class="bi bi-people me-2"></i>จัดการครูผู้สอน
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentAdminPage === 'curriculum.php' ? 'active' : '' ?>" href="/admin/curriculum.php">
                        <i class="bi bi-journal-bookmark me-2"></i>จัดการหลักสูตร
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentAdminPage === 'contacts.php' ? 'active' : '' ?>" href="/admin/contacts.php">
                        <i class="bi bi-envelope-paper me-2"></i>ข้อความติดต่อ
                    </a>
                </li>
            </ul>

            <hr class="border-light border-opacity-25">
            <div class="px-2 pb-2 d-grid gap-2">
                <a href="/index.php" target="_blank" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i>ดูหน้าเว็บไซต์
                </a>
                <a href="/admin/logout.php" class="btn btn-cd-accent btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>ออกจากระบบ
                </a>
            </div>
        </aside>

        <div class="col-lg-9 col-xl-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h3 class="fw-bold text-primary mb-0"><?= e($adminTitle) ?></h3>
                <div class="small text-muted">
                    <i class="bi bi-person-circle me-1 text-primary"></i>
                    <?= e($_SESSION['admin_name'] ?? 'ผู้ดูแลระบบ') ?>
                </div>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show rounded-3" role="alert">
                    <?= e($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
