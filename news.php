<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'ข่าวประชาสัมพันธ์';
$pdo = getDB();

$search = trim($_GET['q'] ?? '');
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: 0;
$page = max(1, filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1);
$perPage = 6;
$offset = ($page - 1) * $perPage;

$where = ["n.status = 'published'"];
$params = [];

if ($search !== '') {
    $where[] = '(n.title LIKE :q OR n.content LIKE :q)';
    $params[':q'] = '%' . $search . '%';
}
if ($categoryId > 0) {
    $where[] = 'n.category_id = :cat';
    $params[':cat'] = $categoryId;
}

$whereSql = implode(' AND ', $where);

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM news n WHERE $whereSql");
$countStmt->execute($params);
$totalRows = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));

$sql = "SELECT n.*, c.category_name, a.full_name AS author_name
        FROM news n
        LEFT JOIN categories c ON n.category_id = c.category_id
        LEFT JOIN admins a ON n.author_id = a.admin_id
        WHERE $whereSql
        ORDER BY n.published_at DESC
        LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$newsList = $stmt->fetchAll();

$categories = $pdo->query('SELECT * FROM categories ORDER BY category_id ASC')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="cd-page-header">
    <div class="container">
        <h2 class="fw-bold mb-1">ข่าวประชาสัมพันธ์</h2>
        <p class="mb-0 small opacity-85">ค้นหาและติดตามข่าวสารตามหมวดหมู่</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <form method="GET" action="<?= e(url('news.php')) ?>" class="row g-2 mb-4 bg-white p-3 rounded-4 border shadow-sm">
            <div class="col-md-6">
                <input type="text" name="q" class="form-control form-control-sm" placeholder="ค้นหาหัวข้อหรือเนื้อหาข่าว..." value="<?= e($search) ?>">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select form-select-sm">
                    <option value="0">ทุกหมวดหมู่</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['category_id'] ?>" <?= $categoryId === (int) $cat['category_id'] ? 'selected' : '' ?>>
                            <?= e($cat['category_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-cd-blue btn-sm"><i class="fa-solid fa-magnifying-glass me-1"></i>ค้นหา</button>
            </div>
        </form>

        <?php if (empty($newsList)): ?>
            <div class="alert alert-info">ไม่พบข่าวประชาสัมพันธ์ที่ตรงกับเงื่อนไข</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($newsList as $item): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="cd-card h-100 d-flex flex-column">
                            <img src="<?= e(image_src($item['image'], 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80')) ?>"
                                 alt="<?= e($item['title']) ?>" class="cd-card-img">
                            <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge cd-badge-category"><?= e($item['category_name'] ?? 'ทั่วไป') ?></span>
                                    <small class="text-muted" style="font-size:0.78rem;"><?= format_date_th($item['published_at']) ?></small>
                                </div>
                                <h6 class="fw-bold mb-2 line-clamp-2"><?= e($item['title']) ?></h6>
                                <p class="text-muted small flex-grow-1 line-clamp-3"><?= e(strip_tags($item['content'])) ?></p>
                                <a href="<?= e(url('news_detail.php?id=' . (int) $item['news_id'])) ?>" class="btn btn-cd-blue btn-sm align-self-start">อ่านต่อ</a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav class="mt-5">
                    <ul class="pagination justify-content-center">
                        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                            <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                                <a class="page-link" href="<?= e(url('news.php?page=' . $p . '&q=' . urlencode($search) . '&category=' . $categoryId)) ?>">
                                    <?= $p ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
