<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'เกี่ยวกับแผนก';
$pdo = getDB();
$dept = $pdo->query('SELECT * FROM department_info LIMIT 1')->fetch() ?: [];

require_once __DIR__ . '/includes/header.php';
?>

<section class="cd-page-header">
    <div class="container">
        <h2 class="fw-bold mb-1">เกี่ยวกับ<?= e($dept['department_name'] ?? SITE_NAME) ?></h2>
        <p class="mb-0 small opacity-85">ประวัติความเป็นมา วิสัยทัศน์ พันธกิจ และปรัชญาของแผนก</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-center mb-5">
            <div class="col-lg-6">
                <h3 class="cd-section-title mb-3">ประวัติความเป็นมา</h3>
                <p class="text-secondary"><?= nl2br(e($dept['history'] ?? '')) ?></p>
                <div class="p-3 rounded-3 bg-warning bg-opacity-10 border border-warning-subtle mt-3">
                    <div class="fw-bold text-cd-blue small mb-1"><i class="fa-solid fa-award text-cd-yellow me-2"></i>ปรัชญาของแผนก</div>
                    <div class="text-dark fw-semibold"><?= e($dept['philosophy'] ?? '') ?></div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cd-card bg-white p-4 text-center">
                    <img src="<?= e(url('assets/images/department-emblem.jpg')) ?>"
                         alt="<?= e($dept['department_name'] ?? SITE_NAME) ?>"
                         class="img-fluid rounded-3" style="max-height: 360px; object-fit: contain;">
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="cd-card p-4 h-100">
                    <div class="cd-icon-box mb-3"><i class="fa-solid fa-eye"></i></div>
                    <h5 class="fw-bold text-cd-blue">วิสัยทัศน์ (Vision)</h5>
                    <p class="text-muted small mb-0"><?= nl2br(e($dept['vision'] ?? '')) ?></p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="cd-card p-4 h-100">
                    <div class="cd-icon-box mb-3"><i class="fa-solid fa-bullseye"></i></div>
                    <h5 class="fw-bold text-cd-blue">พันธกิจ (Mission)</h5>
                    <div class="text-muted small"><?= nl2br(e($dept['mission'] ?? '')) ?></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
