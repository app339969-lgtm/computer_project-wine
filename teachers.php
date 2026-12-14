<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'บุคลากรและครูผู้สอน';
$pdo = getDB();

if ($pdo) {
    $teachers = $pdo->query('SELECT * FROM teachers ORDER BY display_order ASC, id ASC')->fetchAll();
} else {
    $teachers = get_sample_data('teachers');
}

require_once __DIR__ . '/includes/navbar.php';
?>

<section class="cd-page-header">
    <div class="container">
        <h1 class="fw-bold mb-1">บุคลากรและครูผู้สอน</h1>
        <p class="mb-0 opacity-85">คณาจารย์ผู้เชี่ยวชาญประจำ<?= e(SITE_NAME) ?></p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if (empty($teachers)): ?>
            <div class="alert alert-info">ยังไม่มีข้อมูลบุคลากรในระบบ</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($teachers as $t): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="cd-card h-100">
                            <img src="<?= e($t['photo_url'] ?: 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80') ?>"
                                 alt="<?= e($t['full_name']) ?>" class="cd-teacher-img">
                            <div class="p-4">
                                <h5 class="fw-bold mb-1"><?= e($t['full_name']) ?></h5>
                                <div class="text-primary fw-semibold small mb-2"><?= e($t['position']) ?></div>
                                <?php if (!empty($t['education'])): ?>
                                    <div class="small text-muted mb-2"><i class="bi bi-mortarboard me-1"></i><?= e($t['education']) ?></div>
                                <?php endif; ?>
                                <p class="small text-secondary mb-3">
                                    <strong>ความเชี่ยวชาญ:</strong> <?= e($t['specialty']) ?>
                                </p>
                                <div class="border-top pt-3 small text-muted d-grid gap-1">
                                    <?php if (!empty($t['email'])): ?>
                                        <div><i class="bi bi-envelope me-2 text-primary"></i><?= e($t['email']) ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($t['phone'])): ?>
                                        <div><i class="bi bi-telephone me-2 text-primary"></i><?= e($t['phone']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
