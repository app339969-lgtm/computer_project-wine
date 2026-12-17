<?php
declare(strict_types=1);

$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$navLinks = [
    ['file' => 'index.php',      'label' => 'หน้าแรก',          'active' => ['index.php']],
    ['file' => 'about.php',      'label' => 'เกี่ยวกับแผนก',     'active' => ['about.php']],
    ['file' => 'curriculum.php', 'label' => 'หลักสูตร',          'active' => ['curriculum.php']],
    ['file' => 'teachers.php',   'label' => 'บุคลากร',          'active' => ['teachers.php', 'teacher_detail.php']],
    ['file' => 'news.php',       'label' => 'ข่าวประชาสัมพันธ์', 'active' => ['news.php', 'news_detail.php']],
    ['file' => 'gallery.php',    'label' => 'กิจกรรม',          'active' => ['gallery.php', 'gallery_detail.php']],
    ['file' => 'faq.php',        'label' => 'FAQ',              'active' => ['faq.php']],
    ['file' => 'contact.php',    'label' => 'ติดต่อเรา',        'active' => ['contact.php']],
];
?>
<nav class="navbar navbar-expand-lg navbar-dark cd-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(url('index.php')) ?>">
            <span class="cd-brand-logo-wrap">
                <img src="<?= e(url(($deptHeader['logo'] ?: 'assets/images/logo.png') . '?v=2')) ?>" alt="<?= e($deptHeader['department_name'] ?? SITE_NAME) ?>" class="cd-brand-logo">
            </span>
            <span>
                <span class="d-block lh-1"><?= e($deptHeader['department_name'] ?? SITE_NAME) ?></span>
                <small class="fw-normal text-cd-yellow" style="font-size: 0.68rem;"><?= e(SITE_SUBTITLE) ?></small>
            </span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 mt-3 mt-lg-0">
                <?php foreach ($navLinks as $item): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= in_array($currentPage, $item['active'], true) ? 'active' : '' ?>"
                           href="<?= e(url($item['file'])) ?>">
                            <?= e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <button type="button" class="cd-theme-toggle js-theme-toggle" title="สลับโหมดสว่าง/มืด" aria-label="สลับโหมดสว่าง/มืด">
                        <i class="fa-solid fa-moon"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>
