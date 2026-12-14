<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$pdo = getDB();
$stmt = $pdo->prepare(
    "SELECT n.*, c.category_name, a.full_name AS author_name
     FROM news n
     LEFT JOIN categories c ON n.category_id = c.category_id
     LEFT JOIN admins a ON n.author_id = a.admin_id
     WHERE n.news_id = :id AND n.status = 'published'
     LIMIT 1"
);
$stmt->execute([':id' => $id]);
$news = $stmt->fetch();

$pageTitle = $news ? $news['title'] : 'ไม่พบข่าว';
require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container" style="max-width: 920px;">
        <div class="mb-3">
            <a href="<?= e(url('news.php')) ?>" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="fa-solid fa-arrow-left me-1"></i>กลับหน้าข่าวประชาสัมพันธ์
            </a>
        </div>

        <?php if (!$news): ?>
            <div class="alert alert-warning">ไม่พบข่าวประชาสัมพันธ์ที่คุณต้องการ</div>
        <?php else: ?>
            <article class="cd-card p-4 p-lg-5">
                <div class="mb-3 d-flex flex-wrap align-items-center gap-3 small">
                    <span class="badge cd-badge-category"><?= e($news['category_name'] ?? 'ทั่วไป') ?></span>
                    <span class="text-muted"><i class="fa-regular fa-calendar me-1"></i><?= format_date_th($news['published_at']) ?></span>
                    <span class="text-muted"><i class="fa-solid fa-user me-1"></i><?= e($news['author_name'] ?? 'ผู้ดูแลระบบ') ?></span>
                </div>
                <h2 class="fw-bold text-cd-blue mb-4"><?= e($news['title']) ?></h2>
                <?php if (!empty($news['image'])): ?>
                    <img src="<?= e(image_src($news['image'])) ?>" alt="<?= e($news['title']) ?>"
                         class="img-fluid rounded-4 mb-4 w-100" style="max-height: 440px; object-fit: cover;">
                <?php endif; ?>
                <div class="fs-6 lh-lg">
                    <?= strip_tags($news['content'], '<p><br><strong><em><ul><ol><li><h3><h4>') ?>
                </div>
            </article>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
