<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$pdo = getDB();
$news = null;

if ($pdo && $id > 0) {
    $stmt = $pdo->prepare(
        'SELECT n.*, a.full_name AS author_name
         FROM news n
         LEFT JOIN admins a ON n.author_id = a.id
         WHERE n.id = :id AND n.is_published = 1
         LIMIT 1'
    );
    $stmt->execute([':id' => $id]);
    $news = $stmt->fetch() ?: null;

    if ($news) {
        $upd = $pdo->prepare('UPDATE news SET views = views + 1 WHERE id = :id');
        $upd->execute([':id' => $id]);
        $news['views'] = (int) $news['views'] + 1;
    }
} elseif (!$pdo) {
    foreach (get_sample_data('news') as $item) {
        if ((int) $item['id'] === $id || $id === 0) {
            $news = $item;
            break;
        }
    }
}

$pageTitle = $news ? $news['title'] : 'ไม่พบข่าว';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="py-5">
    <div class="container">
        <div class="mb-4">
            <a href="/news.php" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-arrow-left me-1"></i>กลับหน้าข่าวประชาสัมพันธ์
            </a>
        </div>

        <?php if (!$news): ?>
            <div class="alert alert-warning">ไม่พบข่าวประชาสัมพันธ์ที่คุณต้องการ</div>
        <?php else: ?>
            <article class="cd-card p-4 p-lg-5">
                <div class="mb-3 d-flex flex-wrap align-items-center gap-3">
                    <span class="badge cd-badge-category fs-6"><?= e($news['category']) ?></span>
                    <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i><?= format_date_th($news['published_at']) ?></span>
                    <span class="text-muted small"><i class="bi bi-person me-1"></i><?= e($news['author_name'] ?? 'ผู้ดูแลระบบ') ?></span>
                    <span class="text-muted small"><i class="bi bi-eye me-1"></i><?= (int) $news['views'] ?> ครั้ง</span>
                </div>

                <h1 class="fw-bold text-primary mb-4"><?= e($news['title']) ?></h1>

                <?php if (!empty($news['image_url'])): ?>
                    <img src="<?= e($news['image_url']) ?>" alt="<?= e($news['title']) ?>"
                         class="img-fluid rounded-4 mb-4 w-100" style="max-height: 460px; object-fit: cover;">
                <?php endif; ?>

                <div class="lead text-secondary mb-4 fw-normal"><?= e($news['summary']) ?></div>
                <hr>
                <div class="fs-6 lh-lg">
                    <?= strip_tags($news['content'], '<p><br><strong><em><ul><ol><li>') ?>
                </div>
            </article>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
