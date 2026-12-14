<?php
declare(strict_types=1);

require_once __DIR__ . '/../backend/auth_check.php';

$adminTitle = 'Dashboard ภาพรวมระบบ';
$pdo = getDB();

$stats = [
    'news'       => 0,
    'teachers'   => 0,
    'curriculum' => 0,
    'unread'     => 0,
];
$recentNews = [];
$recentContacts = [];

if ($pdo) {
    $stats['news'] = (int) $pdo->query('SELECT COUNT(*) FROM news')->fetchColumn();
    $stats['teachers'] = (int) $pdo->query('SELECT COUNT(*) FROM teachers')->fetchColumn();
    $stats['curriculum'] = (int) $pdo->query('SELECT COUNT(*) FROM curriculum')->fetchColumn();
    $stats['unread'] = (int) $pdo->query('SELECT COUNT(*) FROM contacts WHERE is_read = 0')->fetchColumn();

    $recentNews = $pdo->query('SELECT id, title, category, views, published_at FROM news ORDER BY published_at DESC LIMIT 5')->fetchAll();
    $recentContacts = $pdo->query('SELECT id, sender_name, subject, is_read, created_at FROM contacts ORDER BY created_at DESC LIMIT 5')->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card admin-stat-card p-3 border-start border-4 border-primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">ข่าวประชาสัมพันธ์</div>
                    <div class="fs-2 fw-bold text-primary"><?= $stats['news'] ?></div>
                </div>
                <span class="cd-icon-box"><i class="bi bi-newspaper"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card admin-stat-card p-3 border-start border-4 border-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">บุคลากรและครู</div>
                    <div class="fs-2 fw-bold text-dark"><?= $stats['teachers'] ?></div>
                </div>
                <span class="cd-icon-box"><i class="bi bi-people-fill"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card admin-stat-card p-3 border-start border-4 border-info">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">หลักสูตรที่เปิดสอน</div>
                    <div class="fs-2 fw-bold text-info"><?= $stats['curriculum'] ?></div>
                </div>
                <span class="cd-icon-box"><i class="bi bi-journal-code"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card admin-stat-card p-3 border-start border-4 border-danger">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">ข้อความใหม่</div>
                    <div class="fs-2 fw-bold text-danger"><?= $stats['unread'] ?></div>
                </div>
                <span class="cd-icon-box"><i class="bi bi-envelope-exclamation"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="cd-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">ข่าวประชาสัมพันธ์ล่าสุด</h5>
                <a href="/admin/news.php" class="btn btn-sm btn-outline-primary">จัดการข่าว</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead>
                        <tr><th>หัวข้อ</th><th>หมวดหมู่</th><th>เข้าชม</th><th>วันที่</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentNews)): ?>
                            <tr><td colspan="4" class="text-center text-muted">ยังไม่มีข้อมูล</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentNews as $n): ?>
                                <tr>
                                    <td><?= e($n['title']) ?></td>
                                    <td><span class="badge cd-badge-category"><?= e($n['category']) ?></span></td>
                                    <td><?= (int) $n['views'] ?></td>
                                    <td><?= format_date_th($n['published_at']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="cd-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">ข้อความติดต่อล่าสุด</h5>
                <a href="/admin/contacts.php" class="btn btn-sm btn-outline-primary">ดูทั้งหมด</a>
            </div>
            <div class="list-group list-group-flush">
                <?php if (empty($recentContacts)): ?>
                    <div class="text-center text-muted small py-3">ยังไม่มีข้อความติดต่อ</div>
                <?php else: ?>
                    <?php foreach ($recentContacts as $c): ?>
                        <div class="list-group-item px-0">
                            <div class="d-flex justify-content-between">
                                <strong class="small"><?= e($c['subject']) ?></strong>
                                <?php if ((int) $c['is_read'] === 0): ?>
                                    <span class="badge bg-danger">ใหม่</span>
                                <?php endif; ?>
                            </div>
                            <div class="small text-muted">จาก: <?= e($c['sender_name']) ?> • <?= format_date_th($c['created_at']) ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
