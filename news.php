<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'ข่าวประชาสัมพันธ์';
$search = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');

$pdo = getDB();
if ($pdo) {
    $sql = 'SELECT n.*, a.full_name AS author_name
            FROM news n
            LEFT JOIN admins a ON n.author_id = a.id
            WHERE n.is_published = 1';
    $params = [];

    if ($search !== '') {
        $sql .= ' AND (n.title LIKE :search OR n.summary LIKE :search)';
        $params[':search'] = '%' . $search . '%';
    }
    if ($category !== '') {
        $sql .= ' AND n.category = :category';
        $params[':category'] = $category;
    }

    $sql .= ' ORDER BY n.published_at DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $newsList = $stmt->fetchAll();

    $categories = $pdo->query('SELECT DISTINCT category FROM news WHERE is_published = 1 ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
} else {
    $newsList = get_sample_data('news');
    if ($search !== '') {
        $newsList = array_filter($newsList, static fn($n) => mb_stripos($n['title'] . ' ' . $n['summary'], $search) !== false);
    }
    if ($category !== '') {
        $newsList = array_filter($newsList, static fn($n) => $n['category'] === $category);
    }
    $categories = ['ประชาสัมพันธ์', 'ผลงานนักศึกษา', 'กิจกรรม'];
}

require_once __DIR__ . '/includes/navbar.php';
?>

<section class="cd-page-header">
    <div class="container">
        <h1 class="fw-bold mb-1">ข่าวประชาสัมพันธ์</h1>
        <p class="mb-0 opacity-85">ติดตามข่าวสาร ประกาศ กิจกรรม และความสำเร็จของ<?= e(SITE_NAME) ?></p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <form method="GET" action="/news.php" class="row g-3 mb-4 bg-white p-3 rounded-4 border shadow-sm">
            <div class="col-md-6">
                <input type="text" name="q" class="form-control" placeholder="ค้นหาข่าว..." value="<?= e($search) ?>">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">ทุกหมวดหมู่</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-cd-primary"><i class="bi bi-search me-1"></i>ค้นหา</button>
            </div>
        </form>

        <?php if (empty($newsList)): ?>
            <div class="alert alert-info">ไม่พบข่าวประชาสัมพันธ์ที่ตรงกับเงื่อนไข</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($newsList as $item): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="cd-card h-100 d-flex flex-column">
                            <img src="<?= e($item['image_url'] ?: 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80') ?>"
                                 alt="<?= e($item['title']) ?>" class="cd-card-img">
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge cd-badge-category"><?= e($item['category']) ?></span>
                                    <small class="text-muted"><i class="bi bi-eye me-1"></i><?= (int) $item['views'] ?></small>
                                </div>
                                <h5 class="fw-bold mb-2"><?= e($item['title']) ?></h5>
                                <p class="text-muted small flex-grow-1"><?= e($item['summary']) ?></p>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <small class="text-muted"><?= format_date_th($item['published_at']) ?></small>
                                    <a href="/news_detail.php?id=<?= (int) $item['id'] ?>" class="btn btn-cd-primary btn-sm">อ่านต่อ</a>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
