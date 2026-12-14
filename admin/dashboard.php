<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_login();

$adminTitle = 'Dashboard ภาพรวมระบบ';
$adminActive = 'dashboard';
$pdo = getDB();

$stats = [
    'news'       => (int) $pdo->query('SELECT COUNT(*) FROM news')->fetchColumn(),
    'teachers'   => (int) $pdo->query('SELECT COUNT(*) FROM teachers')->fetchColumn(),
    'curriculum' => (int) $pdo->query('SELECT COUNT(*) FROM curriculum')->fetchColumn(),
    'gallery'    => (int) $pdo->query('SELECT COUNT(*) FROM gallery')->fetchColumn(),
    'banners'    => (int) $pdo->query('SELECT COUNT(*) FROM banners')->fetchColumn(),
    'faqs'       => (int) $pdo->query('SELECT COUNT(*) FROM faqs')->fetchColumn(),
];

$recentNews = $pdo->query(
    'SELECT n.*, c.category_name FROM news n LEFT JOIN categories c ON n.category_id = c.category_id ORDER BY n.published_at DESC LIMIT 6'
)->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card admin-stat-card p-3 border-start border-4 border-primary">
            <div class="small text-muted">ข่าวประชาสัมพันธ์</div>
            <div class="fs-2 fw-bold text-cd-blue"><?= $stats['news'] ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card admin-stat-card p-3 border-start border-4 border-warning">
            <div class="small text-muted">บุคลากรและครู</div>
            <div class="fs-2 fw-bold text-dark"><?= $stats['teachers'] ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card admin-stat-card p-3 border-start border-4 border-info">
            <div class="small text-muted">หลักสูตร</div>
            <div class="fs-2 fw-bold text-info"><?= $stats['curriculum'] ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card admin-stat-card p-3 border-start border-4 border-success">
            <div class="small text-muted">อัลบั้มกิจกรรม</div>
            <div class="fs-2 fw-bold text-success"><?= $stats['gallery'] ?></div>
        </div>
    </div>
</div>

<div class="cd-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">ข่าวประชาสัมพันธ์ล่าสุด</h5>
        <a href="<?= e(url('admin/news/index.php')) ?>" class="btn btn-sm btn-outline-primary">จัดการข่าวทั้งหมด</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover small align-middle mb-0">
            <thead><tr><th>หัวข้อ</th><th>หมวดหมู่</th><th>สถานะ</th><th>วันที่เผยแพร่</th></tr></thead>
            <tbody>
                <?php foreach ($recentNews as $n): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($n['title']) ?></td>
                        <td><span class="badge cd-badge-category"><?= e($n['category_name'] ?? '-') ?></span></td>
                        <td><?= $n['status'] === 'published' ? '<span class="badge bg-success">เผยแพร่</span>' : '<span class="badge bg-secondary">ฉบับร่าง</span>' ?></td>
                        <td><?= format_date_th($n['published_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
