<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'CSRF Token ไม่ถูกต้อง';
    } else {
        $title = trim($_POST['title'] ?? '');
        $eventDate = trim($_POST['event_date'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $coverUrl = trim($_POST['cover_url'] ?? '');

        if ($title === '' || $eventDate === '' || $description === '') {
            $error = 'กรุณากรอกชื่อกิจกรรม วันที่ และรายละเอียดให้ครบถ้วน';
        } else {
            $upload = upload_image($_FILES['cover_file'] ?? [], 'gallery', $coverUrl);
            if (!$upload['ok']) {
                $error = $upload['error'];
            } else {
                $stmt = getDB()->prepare(
                    'INSERT INTO gallery (title, description, event_date, cover_image) VALUES (:title, :desc, :dt, :cover)'
                );
                $stmt->execute([
                    ':title' => $title, ':desc' => $description, ':dt' => $eventDate, ':cover' => $upload['path'],
                ]);
                set_flash('success', 'เพิ่มกิจกรรมเรียบร้อยแล้ว (สามารถกดแก้ไขเพื่อเพิ่มภาพในอัลบั้มได้)');
                redirect('admin/gallery/index.php');
            }
        }
    }
}

$adminTitle = 'เพิ่มกิจกรรมใหม่';
$adminActive = 'gallery';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="cd-card p-4" style="max-width: 720px;">
    <?php if ($error !== ''): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label fw-semibold small">ชื่อกิจกรรม *</label><input type="text" name="title" class="form-control" required></div>
        <div class="mb-3"><label class="form-label fw-semibold small">วันที่จัดกิจกรรม *</label><input type="date" name="event_date" class="form-control" required></div>
        <div class="mb-3"><label class="form-label fw-semibold small">รายละเอียดกิจกรรม *</label><textarea name="description" rows="4" class="form-control" required></textarea></div>
        <div class="mb-3">
            <label class="form-label fw-semibold small">อัปโหลดภาพหน้าปก</label>
            <input type="file" name="cover_file" accept="image/*" class="form-control" data-preview-target="#previewCover">
            <img id="previewCover" class="img-fluid rounded-3 mt-2 d-none" style="max-height:150px;">
        </div>
        <div class="mb-4"><label class="form-label fw-semibold small">หรือ URL ภาพหน้าปก</label><input type="text" name="cover_url" class="form-control"></div>
        <button type="submit" class="btn btn-cd-blue btn-sm">บันทึกกิจกรรม</button>
        <a href="<?= e(url('admin/gallery/index.php')) ?>" class="btn btn-outline-secondary btn-sm">ยกเลิก</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
