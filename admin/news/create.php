<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$pdo = getDB();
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
        $publishedAt = $publishedTs !== false ? date('Y-m-d H:i:s', $publishedTs) : date('Y-m-d H:i:s');
        $imageUrl = trim($_POST['image_url'] ?? '');

        if ($title === '' || $content === '') {
            $error = 'กรุณากรอกหัวข้อและเนื้อหาข่าว';
        } else {
            $upload = upload_image($_FILES['image_file'] ?? [], 'news', $imageUrl);
            if (!$upload['ok']) {
                $error = $upload['error'];
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO news (category_id, title, slug, content, image, author_id, status, published_at)
                     VALUES (:cat, :title, :slug, :content, :image, :author, :status, :published_at)'
                );
                $stmt->execute([
                    ':cat'          => $categoryId,
                    ':title'        => $title,
                    ':slug'         => make_slug($title),
                    ':content'      => $content,
                    ':image'        => $upload['path'],
                    ':author'       => (int) $_SESSION['admin_id'],
                    ':status'       => $status,
                    ':published_at' => $publishedAt,
                ]);
                set_flash('success', 'เพิ่มข่าวประชาสัมพันธ์เรียบร้อยแล้ว');
                redirect('admin/news/index.php');
            }
        }
    }
}

$adminTitle = 'เพิ่มข่าวประชาสัมพันธ์';
$adminActive = 'news';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="cd-card p-4" style="max-width: 780px;">
    <?php if ($error !== ''): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label fw-semibold small">หัวข้อข่าว *</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">หมวดหมู่</label>
                <select name="category_id" class="form-select">
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int) $c['category_id'] ?>"><?= e($c['category_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">สถานะ</label>
                <select name="status" class="form-select">
                    <option value="published">เผยแพร่ทันที</option>
                    <option value="draft">ฉบับร่าง</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">วันที่เผยแพร่</label>
                <input type="datetime-local" name="published_at" class="form-control" value="<?= e(date('Y-m-d\TH:i')) ?>">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold small">เนื้อหาข่าว *</label>
            <textarea name="content" rows="6" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold small">อัปโหลดรูปภาพข่าว (JPG/PNG/WEBP ไม่เกิน 3MB)</label>
            <input type="file" name="image_file" accept="image/*" class="form-control" data-preview-target="#previewImg">
            <img id="previewImg" class="img-fluid rounded-3 mt-2 d-none" style="max-height:160px;">
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold small">หรือระบุ URL รูปภาพ</label>
            <input type="text" name="image_url" class="form-control" placeholder="https://...">
        </div>
        <button type="submit" class="btn btn-cd-blue btn-sm">บันทึกข่าว</button>
        <a href="<?= e(url('admin/news/index.php')) ?>" class="btn btn-outline-secondary btn-sm">ยกเลิก</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
