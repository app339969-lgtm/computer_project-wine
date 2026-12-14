<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$pdo = getDB();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$stmt = $pdo->prepare('SELECT * FROM gallery WHERE gallery_id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$g = $stmt->fetch();
if (!$g) {
    set_flash('danger', 'ไม่พบข้อมูลกิจกรรม');
    redirect('admin/gallery/index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'CSRF Token ไม่ถูกต้อง';
    } else {
        $subAction = $_POST['sub_action'] ?? 'update_gallery';
        if ($subAction === 'add_photo') {
            $caption = trim($_POST['caption'] ?? '');
            $imgUrl = trim($_POST['photo_url'] ?? '');
            $upload = upload_image($_FILES['photo_file'] ?? [], 'gallery', $imgUrl);
            if (!$upload['ok'] || $upload['path'] === '') {
                $error = $upload['error'] ?: 'กรุณาเลือกไฟล์รูปภาพหรือระบุ URL';
            } else {
                $ins = $pdo->prepare('INSERT INTO gallery_images (gallery_id, image_path, caption) VALUES (:gid, :path, :cap)');
                $ins->execute([':gid' => $id, ':path' => $upload['path'], ':cap' => $caption]);
                set_flash('success', 'เพิ่มรูปภาพเข้าอัลบั้มเรียบร้อยแล้ว');
                redirect('admin/gallery/edit.php?id=' . $id);
            }
        } elseif ($subAction === 'delete_photo') {
            $imgId = filter_input(INPUT_POST, 'image_id', FILTER_VALIDATE_INT) ?: 0;
            if ($imgId > 0) {
                $del = $pdo->prepare('DELETE FROM gallery_images WHERE image_id = :img_id AND gallery_id = :gid');
                $del->execute([':img_id' => $imgId, ':gid' => $id]);
                set_flash('success', 'ลบรูปภาพออกจากอัลบั้มเรียบร้อยแล้ว');
                redirect('admin/gallery/edit.php?id=' . $id);
            }
        } else {
            $title = trim($_POST['title'] ?? '');
            $eventDate = trim($_POST['event_date'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $coverUrl = trim($_POST['cover_url'] ?? $g['cover_image']);
            $upload = upload_image($_FILES['cover_file'] ?? [], 'gallery', $coverUrl);
            if ($title === '' || $eventDate === '' || $description === '' || !$upload['ok']) {
                $error = $upload['error'] ?: 'กรุณากรอกข้อมูลให้ครบถ้วน';
            } else {
                $upd = $pdo->prepare('UPDATE gallery SET title=:t, description=:d, event_date=:dt, cover_image=:c WHERE gallery_id=:id');
                $upd->execute([':t' => $title, ':d' => $description, ':dt' => $eventDate, ':c' => $upload['path'], ':id' => $id]);
                set_flash('success', 'แก้ไขข้อมูลกิจกรรมเรียบร้อยแล้ว');
                redirect('admin/gallery/edit.php?id=' . $id);
            }
        }
    }
}

$imgStmt = $pdo->prepare('SELECT * FROM gallery_images WHERE gallery_id = :id ORDER BY image_id ASC');
$imgStmt->execute([':id' => $id]);
$photos = $imgStmt->fetchAll();

$adminTitle = 'แก้ไขกิจกรรมและอัลบั้มภาพ';
$adminActive = 'gallery';
require_once __DIR__ . '/../includes/header.php';
?>

<?php if ($error !== ''): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="cd-card p-4 mb-4">
            <h6 class="fw-bold text-cd-blue mb-3">ข้อมูลกิจกรรม</h6>
            <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="sub_action" value="update_gallery">
                <div class="mb-2"><label class="form-label small fw-semibold">ชื่อกิจกรรม *</label><input type="text" name="title" class="form-control" required value="<?= e($g['title']) ?>"></div>
                <div class="mb-2"><label class="form-label small fw-semibold">วันที่จัด *</label><input type="date" name="event_date" class="form-control" required value="<?= e($g['event_date']) ?>"></div>
                <div class="mb-2"><label class="form-label small fw-semibold">รายละเอียด *</label><textarea name="description" rows="3" class="form-control" required><?= e($g['description']) ?></textarea></div>
                <div class="mb-2"><label class="form-label small fw-semibold">อัปโหลดภาพปกใหม่</label><input type="file" name="cover_file" accept="image/*" class="form-control"></div>
                <div class="mb-3"><label class="form-label small fw-semibold">URL ภาพปก</label><input type="text" name="cover_url" class="form-control" value="<?= e($g['cover_image']) ?>"></div>
                <button type="submit" class="btn btn-cd-blue btn-sm">บันทึกการแก้ไข</button>
                <a href="<?= e(url('admin/gallery/index.php')) ?>" class="btn btn-outline-secondary btn-sm">กลับ</a>
            </form>
        </div>

        <div class="cd-card p-4">
            <h6 class="fw-bold text-cd-blue mb-3">เพิ่มรูปภาพลงอัลบั้ม</h6>
            <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="sub_action" value="add_photo">
                <div class="mb-2"><label class="form-label small fw-semibold">อัปโหลดรูปภาพ</label><input type="file" name="photo_file" accept="image/*" class="form-control"></div>
                <div class="mb-2"><label class="form-label small fw-semibold">หรือ URL รูปภาพ</label><input type="text" name="photo_url" class="form-control"></div>
                <div class="mb-3"><label class="form-label small fw-semibold">คำบรรยายภาพ</label><input type="text" name="caption" class="form-control"></div>
                <button type="submit" class="btn btn-cd-yellow btn-sm">เพิ่มรูปเข้าอัลบั้ม</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="cd-card p-4">
            <h6 class="fw-bold text-cd-blue mb-3">รูปภาพในอัลบั้ม (<?= count($photos) ?> ภาพ)</h6>
            <div class="row g-3">
                <?php if (empty($photos)): ?>
                    <div class="col-12 text-muted small">ยังไม่มีรูปภาพในอัลบั้มนี้</div>
                <?php else: ?>
                    <?php foreach ($photos as $p): ?>
                        <div class="col-sm-6">
                            <div class="border rounded-3 overflow-hidden bg-light">
                                <img src="<?= e(image_src($p['image_path'])) ?>" class="w-100" style="height:150px;object-fit:cover;">
                                <div class="p-2 d-flex justify-content-between align-items-center">
                                    <small class="text-truncate me-2"><?= e($p['caption'] ?: '-') ?></small>
                                    <form method="POST" onsubmit="return confirm('ลบรูปนี้?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="sub_action" value="delete_photo">
                                        <input type="hidden" name="image_id" value="<?= (int) $p['image_id'] ?>">
                                        <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
