<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$pdo = getDB();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$stmt = $pdo->prepare('SELECT * FROM teachers WHERE teacher_id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$t = $stmt->fetch();
if (!$t) {
    set_flash('danger', 'ไม่พบข้อมูลบุคลากร');
    redirect('admin/teachers/index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'CSRF Token ไม่ถูกต้อง';
    } else {
        $fullName = trim($_POST['full_name'] ?? '');
        $position = trim($_POST['position'] ?? '');
        $education = trim($_POST['education'] ?? '');
        $biography = trim($_POST['biography'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $imageUrl = trim($_POST['image_url'] ?? $t['image']);

        if ($fullName === '' || $position === '') {
            $error = 'กรุณากรอกชื่อ-นามสกุล และตำแหน่ง';
        } else {
            $upload = upload_image($_FILES['image_file'] ?? [], 'teachers', $imageUrl);
            if (!$upload['ok']) {
                $error = $upload['error'];
            } else {
                $upd = $pdo->prepare(
                    'UPDATE teachers SET full_name=:name, position=:pos, education=:edu, biography=:bio, image=:img, email=:email, phone=:phone WHERE teacher_id=:id'
                );
                $upd->execute([
                    ':name' => $fullName, ':pos' => $position, ':edu' => $education,
                    ':bio' => $biography, ':img' => $upload['path'], ':email' => $email, ':phone' => $phone, ':id' => $id,
                ]);
                set_flash('success', 'แก้ไขข้อมูลบุคลากรเรียบร้อยแล้ว');
                redirect('admin/teachers/index.php');
            }
        }
    }
}

$adminTitle = 'แก้ไขข้อมูลบุคลากร';
$adminActive = 'teachers';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="cd-card p-4" style="max-width: 720px;">
    <?php if ($error !== ''): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label fw-semibold small">ชื่อ-นามสกุล *</label><input type="text" name="full_name" class="form-control" required value="<?= e($t['full_name']) ?>"></div>
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label fw-semibold small">ตำแหน่ง *</label><input type="text" name="position" class="form-control" required value="<?= e($t['position']) ?>"></div>
            <div class="col-md-6"><label class="form-label fw-semibold small">วุฒิการศึกษา</label><input type="text" name="education" class="form-control" value="<?= e($t['education']) ?>"></div>
        </div>
        <div class="mb-3"><label class="form-label fw-semibold small">ประวัติและความเชี่ยวชาญ</label><textarea name="biography" rows="3" class="form-control"><?= e($t['biography']) ?></textarea></div>
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label fw-semibold small">อีเมล</label><input type="email" name="email" class="form-control" value="<?= e($t['email']) ?>"></div>
            <div class="col-md-6"><label class="form-label fw-semibold small">เบอร์โทรศัพท์</label><input type="text" name="phone" class="form-control" value="<?= e($t['phone']) ?>"></div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold small">อัปโหลดรูปภาพใหม่</label>
            <input type="file" name="image_file" accept="image/*" class="form-control" data-preview-target="#previewTeacher">
            <img id="previewTeacher" src="<?= e(image_src($t['image'])) ?>" class="img-fluid rounded-3 mt-2 <?= empty($t['image']) ? 'd-none' : '' ?>" style="max-height:140px;">
        </div>
        <div class="mb-4"><label class="form-label fw-semibold small">หรือ URL รูปภาพ</label><input type="text" name="image_url" class="form-control" value="<?= e($t['image']) ?>"></div>
        <button type="submit" class="btn btn-cd-blue btn-sm">บันทึกการแก้ไข</button>
        <a href="<?= e(url('admin/teachers/index.php')) ?>" class="btn btn-outline-secondary btn-sm">ยกเลิก</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
