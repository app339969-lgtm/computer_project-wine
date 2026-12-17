<?php
declare(strict_types=1);

$adminTitle = $adminTitle ?? 'Admin Dashboard';
$adminActive = $adminActive ?? 'dashboard';
$adminUser = current_admin();
$flash = get_flash();

$menu = [
    ['key' => 'dashboard',  'href' => 'admin/dashboard.php',         'icon' => 'fa-gauge-high',       'label' => 'Dashboard'],
    ['key' => 'news',       'href' => 'admin/news/index.php',        'icon' => 'fa-newspaper',        'label' => 'จัดการข่าว'],
    ['key' => 'teachers',   'href' => 'admin/teachers/index.php',    'icon' => 'fa-chalkboard-user',  'label' => 'จัดการบุคลากร'],
    ['key' => 'curriculum', 'href' => 'admin/curriculum/index.php',  'icon' => 'fa-book',             'label' => 'จัดการหลักสูตร'],
    ['key' => 'gallery',    'href' => 'admin/gallery/index.php',     'icon' => 'fa-images',           'label' => 'จัดการกิจกรรม'],
    ['key' => 'banners',    'href' => 'admin/banners/index.php',     'icon' => 'fa-panorama',         'label' => 'จัดการแบนเนอร์'],
    ['key' => 'faq',        'href' => 'admin/faq/index.php',         'icon' => 'fa-circle-question',  'label' => 'จัดการ FAQ'],
    ['key' => 'contacts',   'href' => 'admin/contacts/index.php',    'icon' => 'fa-address-book',     'label' => 'ข้อมูลติดต่อ/แผนก'],
    ['key' => 'users',      'href' => 'admin/users/index.php',       'icon' => 'fa-users-gear',       'label' => 'จัดการผู้ดูแล'],
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($adminTitle) ?> | Admin <?= e(SITE_NAME) ?></title>
    <link rel="icon" type="image/png" href="<?= e(url('assets/images/logo.png?v=2')) ?>">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= e(url('assets/css/style.css?v=6')) ?>" rel="stylesheet">
    <link href="<?= e(url('assets/css/admin.css')) ?>" rel="stylesheet">
    <script>
        (function () {
            try {
                var t = localStorage.getItem('cd_theme') || 'light';
                document.documentElement.setAttribute('data-theme', t);
                document.documentElement.setAttribute('data-bs-theme', t);
            } catch (e) {}
        })();
    </script>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-lg-3 col-xl-2 admin-sidebar p-3 d-flex flex-column">
            <a href="<?= e(url('admin/dashboard.php')) ?>" class="d-flex align-items-center gap-2 text-white text-decoration-none mb-4 px-2 pt-2">
                <span class="cd-brand-logo-wrap">
                    <img src="<?= e(url('assets/images/logo.png?v=2')) ?>" alt="<?= e(SITE_NAME) ?>" class="cd-brand-logo">
                </span>
                <div class="fw-bold lh-1">Admin Panel</div>
            </a>
            <ul class="nav flex-column flex-grow-1">
                <?php foreach ($menu as $m): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $adminActive === $m['key'] ? 'active' : '' ?>" href="<?= e(url($m['href'])) ?>">
                            <i class="fa-solid <?= e($m['icon']) ?> me-2"></i><?= e($m['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <hr class="border-light border-opacity-25">
            <div class="px-2 pb-2 d-grid gap-2">
                <a href="<?= e(url('index.php')) ?>" target="_blank" class="btn btn-outline-light btn-sm">
                    <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>ดูหน้าเว็บไซต์
                </a>
                <a href="<?= e(url('admin/logout.php')) ?>" class="btn btn-cd-yellow btn-sm">
                    <i class="fa-solid fa-right-from-bracket me-1"></i>ออกจากระบบ
                </a>
            </div>
        </aside>
        <div class="col-lg-9 col-xl-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h4 class="fw-bold text-cd-blue mb-0"><?= e($adminTitle) ?></h4>
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="cd-theme-toggle cd-theme-toggle-admin js-theme-toggle" title="สลับโหมดสว่าง/มืด" aria-label="สลับโหมดสว่าง/มืด">
                        <i class="fa-solid fa-moon"></i>
                    </button>
                    <div class="small text-muted">
                        <i class="fa-solid fa-user-circle me-1 text-cd-blue"></i>
                        <?= e($adminUser['full_name']) ?> (<?= e($adminUser['role']) ?>)
                    </div>
                </div>
            </div>
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show rounded-3">
                    <?= e($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
