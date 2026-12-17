<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$pdo = getDB();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$stmt = $pdo->prepare('SELECT * FROM news WHERE news_id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();
if (!$item) {
    set_flash('danger', 'ไม่พบข้อมูลข่าว');
    redirect('admin/news/index.php');
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY category_id ASC')->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'CSRF Token ไม่ถูกต้อง';
    } else {
        $title = trim($_POST['title'] ?? '');
        $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT) ?: null;
        $content = trim($_POST['content'] ?? '');
        $status = ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published';
        $publishedInput = trim($_POST['published_at'] ?? '');
        $publishedTs = $publishedInput !== '' ? strtotime($publishedInput) : false;
        $publishedAt = $publishedTs !== false ? date('Y-m-d H:i:s', $publishedTs) : $item['published_at'];
        $imageUrl = trim($_POST['image_url'] ?? $item['image']);

        if ($title === '' || $content === '') {
            $error = 'กรุณากรอกหัวข้อและเนื้อหาข่าว';
        } else {
            $upload = upload_image($_FILES['image_file'] ?? [], 'news', $imageUrl);
            if (!$upload['ok']) {
                $error = $upload['error'];
            } else {
                $upd = $pdo->prepare(
                    'UPDATE news SET category_id=:cat, title=:title, content=:content, image=:image, status=:status, published_at=:published_at WHERE news_id=:id'
                );
                $upd->execute([
                    ':cat' => $categoryId, ':title' => $title, ':content' => $content,
                    ':image' => $upload['path'], ':status' => $status, ':published_at' => $publishedAt, ':id' => $id,
                ]);
                set_flash('success', 'แก้ไขข่าวเรียบร้อยแล้ว');
                redirect('admin/news/index.php');
            }
        }
    }
}

$adminTitle = 'แก้ไขข่าวประชาสัมพันธ์';
$adminActive = 'news';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="cd-card p-4" style="max-width: 780px;">
    <?php if ($error !== ''): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label fw-semibold small">หัวข้อข่าว *</label>
            <input type="text" name="title" class="form-control" required value="<?= e($item['title']) ?>">
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">หมวดหมู่</label>
                <select name="category_id" class="form-select">
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int) $c['category_id'] ?>" <?= (int) $item['category_id'] === (int) $c['category_id'] ? 'selected' : '' ?>>
                            <?= e($c['category_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">สถานะ</label>
                <select name="status" class="form-select">
                    <option value="published" <?= $item['status'] === 'published' ? 'selected' : '' ?>>เผยแพร่</option>
                    <option value="draft" <?= $item['status'] === 'draft' ? 'selected' : '' ?>>ฉบับร่าง</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">วันที่เผยแพร่</label>
                <?php $pubVal = !empty($item['published_at']) ? date('Y-m-d\TH:i', strtotime($item['published_at'])) : date('Y-m-d\TH:i'); ?>
                <input type="datetime-local" name="published_at" class="form-control" value="<?= e($pubVal) ?>">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold small">เนื้อหาข่าว *</label>
            <textarea name="content" rows="6" class="form-control" required><?= e($item['content']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold small">อัปโหลดรูปภาพใหม่</label>
            <input type="file" name="image_file" accept="image/*" class="form-control" data-preview-target="#previewImg">
            <img id="previewImg" src="<?= e(image_src($item['image'])) ?>" class="img-fluid rounded-3 mt-2 <?= empty($item['image']) ? 'd-none' : '' ?>" style="max-height:160px;">
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold small">หรือ URL รูปภาพ</label>
            <input type="text" name="image_url" class="form-control" value="<?= e($item['image']) ?>">
        </div>
        <button type="submit" class="btn btn-cd-blue btn-sm">บันทึกการแก้ไข</button>
        <a href="<?= e(url('admin/news/index.php')) ?>" class="btn btn-outline-secondary btn-sm">ยกเลิก</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
