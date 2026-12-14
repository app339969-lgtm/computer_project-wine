<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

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
        $imageUrl = trim($_POST['image_url'] ?? '');

        if ($fullName === '' || $position === '') {
            $error = 'กรุณากรอกชื่อ-นามสกุล และตำแหน่ง';
        } else {
            $upload = upload_image($_FILES['image_file'] ?? [], 'teachers', $imageUrl);
            if (!$upload['ok']) {
                $error = $upload['error'];
            } else {
                $stmt = getDB()->prepare(
                    'INSERT INTO teachers (full_name, position, education, biography, image, email, phone)
                     VALUES (:name, :pos, :edu, :bio, :img, :email, :phone)'
                );
                $stmt->execute([
                    ':name' => $fullName, ':pos' => $position, ':edu' => $education,
                    ':bio' => $biography, ':img' => $upload['path'], ':email' => $email, ':phone' => $phone,
                ]);
                set_flash('success', 'เพิ่มข้อมูลบุคลากรเรียบร้อยแล้ว');
                redirect('admin/teachers/index.php');
            }
        }
    }
}

$adminTitle = 'เพิ่มข้อมูลบุคลากร';
$adminActive = 'teachers';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="cd-card p-4" style="max-width: 720px;">
    <?php if ($error !== ''): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label fw-semibold small">ชื่อ-นามสกุล *</label><input type="text" name="full_name" class="form-control" required></div>
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label fw-semibold small">ตำแหน่ง *</label><input type="text" name="position" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label fw-semibold small">วุฒิการศึกษา</label><input type="text" name="education" class="form-control"></div>
        </div>
        <div class="mb-3"><label class="form-label fw-semibold small">ประวัติและความเชี่ยวชาญ</label><textarea name="biography" rows="3" class="form-control"></textarea></div>
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label fw-semibold small">อีเมล</label><input type="email" name="email" class="form-control"></div>
            <div class="col-md-6"><label class="form-label fw-semibold small">เบอร์โทรศัพท์</label><input type="text" name="phone" class="form-control"></div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold small">อัปโหลดรูปภาพ</label>
            <input type="file" name="image_file" accept="image/*" class="form-control" data-preview-target="#previewTeacher">
            <img id="previewTeacher" class="img-fluid rounded-3 mt-2 d-none" style="max-height:140px;">
        </div>
        <div class="mb-4"><label class="form-label fw-semibold small">หรือ URL รูปภาพ</label><input type="text" name="image_url" class="form-control"></div>
        <button type="submit" class="btn btn-cd-blue btn-sm">บันทึกข้อมูล</button>
        <a href="<?= e(url('admin/teachers/index.php')) ?>" class="btn btn-outline-secondary btn-sm">ยกเลิก</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
