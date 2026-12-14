<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'บุคลากร';
$pdo = getDB();
$teachers = $pdo->query('SELECT * FROM teachers ORDER BY teacher_id ASC')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="cd-page-header">
    <div class="container">
        <h2 class="fw-bold mb-1">บุคลากรและครูผู้สอน (<?= count($teachers) ?> ท่าน)</h2>
        <p class="mb-0 small opacity-85">คลิกที่รายชื่อเพื่อดูประวัติและข้อมูลติดต่อรายบุคคล</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($teachers as $t): ?>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="cd-card p-4 h-100 text-center d-flex flex-column">
                        <div class="mb-3">
                            <img src="<?= e(image_src($t['image'], 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80')) ?>"
                                 alt="<?= e($t['full_name']) ?>" class="cd-teacher-avatar">
                        </div>
                        <h6 class="fw-bold mb-1"><?= e($t['full_name']) ?></h6>
                        <div class="text-cd-blue fw-semibold mb-2" style="font-size:0.8rem;"><?= e($t['position']) ?></div>
                        <?php if (!empty($t['education'])): ?>
                            <div class="text-muted mb-2" style="font-size:0.78rem;"><i class="fa-solid fa-graduation-cap me-1"></i><?= e($t['education']) ?></div>
                        <?php endif; ?>
                        <p class="text-secondary mb-3 flex-grow-1 line-clamp-2" style="font-size:0.8rem;"><?= e($t['biography']) ?></p>
                        <a href="<?= e(url('teacher_detail.php?id=' . (int) $t['teacher_id'])) ?>" class="btn btn-outline-primary btn-sm rounded-3">
                            ดูประวัติอาจารย์
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
