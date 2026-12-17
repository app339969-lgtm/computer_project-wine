<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$adminTitle = 'จัดการข่าวประชาสัมพันธ์';
$adminActive = 'news';
$pdo = getDB();
$newsList = $pdo->query(
    'SELECT n.*, c.category_name, a.full_name AS author_name
     FROM news n
     LEFT JOIN categories c ON n.category_id = c.category_id
     LEFT JOIN admins a ON n.author_id = a.admin_id
     ORDER BY n.published_at DESC, n.news_id DESC'
)->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">ทั้งหมด <?= count($newsList) ?> รายการ</span>
    <a href="<?= e(url('admin/news/create.php')) ?>" class="btn btn-cd-blue btn-sm">
        <i class="fa-solid fa-plus me-1"></i>เพิ่มข่าวใหม่
    </a>
</div>

<div class="cd-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead>
                <tr><th>หัวข้อข่าว</th><th>หมวดหมู่</th><th>สถานะ</th><th>วันที่เผยแพร่</th><th class="text-end">จัดการ</th></tr>
            </thead>
            <tbody>
                <?php foreach ($newsList as $n): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($n['title']) ?></td>
                        <td><span class="badge cd-badge-category"><?= e($n['category_name'] ?? '-') ?></span></td>
                        <td><?= $n['status'] === 'published' ? '<span class="badge bg-success">เผยแพร่</span>' : '<span class="badge bg-secondary">ฉบับร่าง</span>' ?></td>
                        <td><?= format_date_th($n['published_at']) ?></td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="<?= e(url('admin/news/edit.php?id=' . (int) $n['news_id'])) ?>" class="btn btn-sm btn-outline-primary" title="แก้ไข"><i class="fa-solid fa-pen"></i></a>
                                <form action="<?= e(url('admin/news/delete.php')) ?>" method="POST" class="d-inline js-delete-form" data-item-name="<?= e($n['title']) ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $n['news_id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="ลบ"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
