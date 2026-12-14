<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$pdo = getDB();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$stmt = $pdo->prepare('SELECT * FROM banners WHERE banner_id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$b = $stmt->fetch();
if (!$b) {
    set_flash('danger', 'ไม่พบข้อมูลแบนเนอร์');
    redirect('admin/banners/index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'CSRF Token ไม่ถูกต้อง';
    } else {
        $title = trim($_POST['title'] ?? '');
        $link = trim($_POST['link'] ?? '');
        $status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';
        $sortOrder = filter_input(INPUT_POST, 'sort_order', FILTER_VALIDATE_INT) ?: 0;
        $imageUrl = trim($_POST['image_url'] ?? $b['image']);
        $upload = upload_image($_FILES['image_file'] ?? [], 'banners', $imageUrl);
        if ($title === '' || !$upload['ok']) {
            $error = $upload['error'] ?: 'กรุณากรอกชื่อแบนเนอร์';
        } else {
            $upd = $pdo->prepare('UPDATE banners SET title=:t, image=:img, link=:lnk, status=:st, sort_order=:ord WHERE banner_id=:id');
            $upd->execute([':t' => $title, ':img' => $upload['path'], ':lnk' => $link, ':st' => $status, ':ord' => $sortOrder, ':id' => $id]);
            set_flash('success', 'แก้ไขแบนเนอร์เรียบร้อยแล้ว');
            redirect('admin/banners/index.php');
        }
    }
}

$adminTitle = 'แก้ไขแบนเนอร์';
$adminActive = 'banners';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="cd-card p-4" style="max-width: 680px;">
    <?php if ($error !== ''): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label fw-semibold small">ชื่อแบนเนอร์ *</label><input type="text" name="title" class="form-control" required value="<?= e($b['title']) ?>"></div>
        <div class="row g-3 mb-3">
            <div class="col-md-5"><label class="form-label fw-semibold small">ลิงก์ปลายทาง</label><input type="text" name="link" class="form-control" value="<?= e($b['link']) ?>"></div>
            <div class="col-md-4"><label class="form-label fw-semibold small">สถานะ</label><select name="status" class="form-select"><option value="active" <?= $b['status'] === 'active' ? 'selected' : '' ?>>เปิดใช้งาน</option><option value="inactive" <?= $b['status'] === 'inactive' ? 'selected' : '' ?>>ปิด</option></select></div>
            <div class="col-md-3"><label class="form-label fw-semibold small">ลำดับ</label><input type="number" name="sort_order" class="form-control" value="<?= (int) $b['sort_order'] ?>"></div>
        </div>
        <div class="mb-3"><label class="form-label fw-semibold small">อัปโหลดรูปใหม่</label><input type="file" name="image_file" accept="image/*" class="form-control" data-preview-target="#previewBanner"><img id="previewBanner" src="<?= e(image_src($b['image'])) ?>" class="img-fluid rounded-3 mt-2" style="max-height:150px;"></div>
        <div class="mb-4"><label class="form-label fw-semibold small">หรือ URL รูปแบนเนอร์</label><input type="text" name="image_url" class="form-control" value="<?= e($b['image']) ?>"></div>
        <button type="submit" class="btn btn-cd-blue btn-sm">บันทึกการแก้ไข</button>
        <a href="<?= e(url('admin/banners/index.php')) ?>" class="btn btn-outline-secondary btn-sm">ยกเลิก</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
