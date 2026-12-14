<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$pdo = getDB();
$stmt = $pdo->prepare('SELECT * FROM teachers WHERE teacher_id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$teacher = $stmt->fetch();

$pageTitle = $teacher ? $teacher['full_name'] : 'ไม่พบข้อมูลบุคลากร';
require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container" style="max-width: 860px;">
        <div class="mb-3">
            <a href="<?= e(url('teachers.php')) ?>" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="fa-solid fa-arrow-left me-1"></i>กลับหน้ารายชื่อบุคลากร
            </a>
        </div>

        <?php if (!$teacher): ?>
            <div class="alert alert-warning">ไม่พบข้อมูลบุคลากรที่ต้องการ</div>
        <?php else: ?>
            <div class="cd-card p-4 p-lg-5">
                <div class="row g-4 align-items-center">
                    <div class="col-md-4 text-center">
                        <img src="<?= e(image_src($teacher['image'], 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80')) ?>"
                             alt="<?= e($teacher['full_name']) ?>" class="img-fluid rounded-4 shadow-sm" style="max-height: 280px; object-fit: cover;">
                    </div>
                    <div class="col-md-8">
                        <span class="badge cd-badge-category mb-2"><?= e($teacher['position']) ?></span>
                        <h3 class="fw-bold text-cd-blue mb-2"><?= e($teacher['full_name']) ?></h3>
                        <p class="text-muted small mb-3"><i class="fa-solid fa-graduation-cap me-2"></i><strong>วุฒิการศึกษา:</strong> <?= e($teacher['education']) ?></p>
                        <div class="mb-3">
                            <h6 class="fw-bold">ประวัติและความเชี่ยวชาญ</h6>
                            <p class="text-secondary small mb-0"><?= nl2br(e($teacher['biography'])) ?></p>
                        </div>
                        <div class="border-top pt-3 small text-muted d-grid gap-1">
                            <div><i class="fa-solid fa-envelope me-2 text-cd-blue"></i><?= e($teacher['email']) ?></div>
                            <div><i class="fa-solid fa-phone me-2 text-cd-blue"></i><?= e($teacher['phone']) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
