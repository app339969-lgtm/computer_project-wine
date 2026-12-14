<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'กิจกรรมและภาพถ่าย';
$pdo = getDB();
$galleries = $pdo->query(
    'SELECT g.*, (SELECT COUNT(*) FROM gallery_images gi WHERE gi.gallery_id = g.gallery_id) AS image_count
     FROM gallery g
     ORDER BY g.event_date DESC, g.gallery_id DESC'
)->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="cd-page-header">
    <div class="container">
        <h2 class="fw-bold mb-1">กิจกรรมและภาพถ่าย</h2>
        <p class="mb-0 small opacity-85">อัลบั้มภาพกิจกรรมและโครงการของแผนกวิชาคอมพิวเตอร์</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if (empty($galleries)): ?>
            <div class="alert alert-info">ยังไม่มีอัลบั้มกิจกรรมในระบบ</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($galleries as $g): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="cd-card h-100 d-flex flex-column">
                            <img src="<?= e(image_src($g['cover_image'], 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=800&q=80')) ?>"
                                 alt="<?= e($g['title']) ?>" class="cd-card-img">
                            <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-2 small">
                                    <span class="badge cd-badge-category"><i class="fa-regular fa-images me-1"></i><?= (int) $g['image_count'] ?> ภาพ</span>
                                    <span class="text-muted"><?= format_date_th($g['event_date']) ?></span>
                                </div>
                                <h6 class="fw-bold mb-2 line-clamp-2"><?= e($g['title']) ?></h6>
                                <p class="text-muted small flex-grow-1 line-clamp-2"><?= e($g['description']) ?></p>
                                <a href="<?= e(url('gallery_detail.php?id=' . (int) $g['gallery_id'])) ?>" class="btn btn-cd-blue btn-sm align-self-start">
                                    เปิดดูอัลบั้ม
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
