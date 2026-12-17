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
        $specialty = trim($_POST['specialty'] ?? '');
        $imageUrl = trim($_POST['image_url'] ?? '');

        if ($fullName === '' || $position === '') {
            $error = 'กรุณากรอกชื่อ-นามสกุล และตำแหน่ง';
        } else {
            $upload = upload_image($_FILES['image_file'] ?? [], 'teachers', $imageUrl);
            if (!$upload['ok']) {
                $error = $upload['error'];
            } else {
                $nextOrder = (int) getDB()->query('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM teachers')->fetchColumn();
                $stmt = getDB()->prepare(
                    'INSERT INTO teachers (full_name, position, education, specialty, image, sort_order) VALUES (:name, :pos, :edu, :sp, :img, :ord)'
                );
                $stmt->execute([
                    ':name' => $fullName, ':pos' => $position, ':edu' => $education, ':sp' => $specialty, ':img' => $upload['path'], ':ord' => $nextOrder,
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

<div class="cd-card p-4" style="max-width: 600px;">
    <?php if ($error !== ''): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label fw-semibold small">ชื่อ-นามสกุล *</label><input type="text" name="full_name" class="form-control" required></div>
        <div class="mb-3"><label class="form-label fw-semibold small">ตำแหน่ง *</label><input type="text" name="position" class="form-control" required></div>
        <div class="mb-3"><label class="form-label fw-semibold small">วุฒิการศึกษา</label><input type="text" name="education" class="form-control" placeholder="เช่น วท.ม. เทคโนโลยีสารสนเทศ"></div>
        <div class="mb-3"><label class="form-label fw-semibold small">ด้าน</label><input type="text" name="specialty" class="form-control" placeholder="เช่น การพัฒนาเว็บ, ระบบเครือข่าย, กราฟิก"></div>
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
