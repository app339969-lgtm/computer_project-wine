<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$pdo = getDB();

$stmt = $pdo->prepare('SELECT * FROM gallery WHERE gallery_id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$gallery = $stmt->fetch();

$images = [];
if ($gallery) {
    $imgStmt = $pdo->prepare('SELECT * FROM gallery_images WHERE gallery_id = :id ORDER BY image_id ASC');
    $imgStmt->execute([':id' => $id]);
    $images = $imgStmt->fetchAll();
}

$pageTitle = $gallery ? $gallery['title'] : 'ไม่พบอัลบั้มกิจกรรม';
require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="mb-3">
            <a href="<?= e(url('gallery.php')) ?>" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="fa-solid fa-arrow-left me-1"></i>กลับหน้ากิจกรรมและภาพถ่าย
            </a>
        </div>

        <?php if (!$gallery): ?>
            <div class="alert alert-warning">ไม่พบอัลบั้มกิจกรรมที่คุณต้องการ</div>
        <?php else: ?>
            <div class="cd-card p-4 mb-4">
                <span class="badge cd-badge-category mb-2"><i class="fa-regular fa-calendar me-1"></i><?= format_date_th($gallery['event_date']) ?></span>
                <h2 class="fw-bold text-cd-blue mb-2"><?= e($gallery['title']) ?></h2>
                <p class="text-secondary mb-0"><?= nl2br(e($gallery['description'])) ?></p>
            </div>

            <div class="row g-4">
                <?php if (empty($images) && !empty($gallery['cover_image'])): ?>
                    <div class="col-sm-6 col-md-4">
                        <div class="cd-card h-100">
                            <img src="<?= e(image_src($gallery['cover_image'])) ?>" alt="<?= e($gallery['title']) ?>" class="w-100" style="height:230px;object-fit:cover;">
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($images as $img): ?>
                        <div class="col-sm-6 col-md-4">
                            <div class="cd-card h-100">
                                <img src="<?= e(image_src($img['image_path'])) ?>" alt="<?= e($img['caption']) ?>" class="w-100" style="height:230px;object-fit:cover;">
                                <?php if (!empty($img['caption'])): ?>
                                    <div class="p-3 small text-muted"><?= e($img['caption']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
