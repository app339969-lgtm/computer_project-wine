<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$pdo = getDB();
$stmt = $pdo->prepare('SELECT teacher_id, full_name, position, education, specialty, image FROM teachers WHERE teacher_id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$teacher = $stmt->fetch();

$pageTitle = $teacher ? $teacher['full_name'] : 'ไม่พบข้อมูลบุคลากร';
require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container" style="max-width: 660px;">
        <div class="mb-3">
            <a href="<?= e(url('teachers.php')) ?>" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="fa-solid fa-arrow-left me-1"></i>กลับหน้ารายชื่อบุคลากร
            </a>
        </div>

        <?php if (!$teacher): ?>
            <div class="alert alert-warning">ไม่พบข้อมูลบุคลากรที่ต้องการ</div>
        <?php else: ?>
            <div class="cd-card p-4 p-lg-5 text-center">
                <img src="<?= e(image_src($teacher['image'], 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80')) ?>"
                     alt="<?= e($teacher['full_name']) ?>" class="img-fluid rounded-4 shadow-sm mb-4" style="max-height: 300px; object-fit: cover;">
                <h3 class="fw-bold text-cd-blue mb-2"><?= e($teacher['full_name']) ?></h3>
                <div class="mb-2"><span class="badge cd-badge-category fs-6 px-3 py-2"><?= e($teacher['position']) ?></span></div>
                <?php if (!empty($teacher['education'])): ?>
                    <p class="text-muted small mb-3"><i class="fa-solid fa-graduation-cap me-1 text-cd-blue"></i><?= e($teacher['education']) ?></p>
                <?php endif; ?>
                <?php if (!empty($teacher['specialty'])): ?>
                    <div class="bg-light rounded-3 p-3 text-start mt-3">
                        <div class="fw-semibold small text-cd-blue mb-1"><i class="fa-solid fa-star text-cd-yellow me-1"></i>ด้าน</div>
                        <div class="small text-secondary"><?= e($teacher['specialty']) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
