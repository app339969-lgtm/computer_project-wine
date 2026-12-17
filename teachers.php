<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'บุคลากร';
$pdo = getDB();
$teachers = $pdo->query('SELECT teacher_id, full_name, position, education, specialty, image FROM teachers ORDER BY sort_order ASC, teacher_id ASC')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="cd-page-header">
    <div class="container">
        <h2 class="fw-bold mb-1">บุคลากรและครูผู้สอน (<?= count($teachers) ?> ท่าน)</h2>
        <p class="mb-0 small opacity-85">คณาจารย์ประจำ<?= e(SITE_NAME) ?></p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($teachers as $t): ?>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <a href="<?= e(url('teacher_detail.php?id=' . (int) $t['teacher_id'])) ?>" class="text-decoration-none text-dark">
                        <div class="cd-card p-4 h-100 text-center d-flex flex-column align-items-center">
                            <div class="mb-3">
                                <img src="<?= e(image_src($t['image'], 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80')) ?>"
                                     alt="<?= e($t['full_name']) ?>" class="cd-teacher-avatar">
                            </div>
                            <h6 class="fw-bold mb-1 text-cd-blue"><?= e($t['full_name']) ?></h6>
                            <div class="text-muted small mb-1"><?= e($t['position']) ?></div>
                            <?php if (!empty($t['education'])): ?>
                                <div class="text-muted mb-2" style="font-size:0.78rem;"><i class="fa-solid fa-graduation-cap me-1 text-cd-blue"></i><?= e($t['education']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($t['specialty'])): ?>
                                <div class="mt-auto pt-2 border-top w-100">
                                    <span class="badge cd-badge-category mb-1">ด้าน</span>
                                    <p class="text-secondary mb-0 line-clamp-2" style="font-size:0.78rem;"><?= e($t['specialty']) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
