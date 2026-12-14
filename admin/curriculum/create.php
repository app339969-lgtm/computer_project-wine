<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'CSRF Token ไม่ถูกต้อง';
    } else {
        $name = trim($_POST['curriculum_name'] ?? '');
        $level = trim($_POST['education_level'] ?? '');
        $duration = trim($_POST['duration'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $admission = trim($_POST['admission_info'] ?? '');

        if ($name === '' || $level === '' || $duration === '' || $description === '') {
            $error = 'กรุณากรอกข้อมูลหลักสูตรให้ครบถ้วน';
        } else {
            $stmt = getDB()->prepare(
                'INSERT INTO curriculum (curriculum_name, education_level, description, duration, admission_info)
                 VALUES (:name, :lvl, :desc, :dur, :adm)'
            );
            $stmt->execute([
                ':name' => $name, ':lvl' => $level, ':desc' => $description, ':dur' => $duration, ':adm' => $admission,
            ]);
            set_flash('success', 'เพิ่มหลักสูตรเรียบร้อยแล้ว');
            redirect('admin/curriculum/index.php');
        }
    }
}

$adminTitle = 'เพิ่มหลักสูตรใหม่';
$adminActive = 'curriculum';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="cd-card p-4" style="max-width: 720px;">
    <?php if ($error !== ''): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
    <form method="POST">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label fw-semibold small">ชื่อหลักสูตร *</label><input type="text" name="curriculum_name" class="form-control" required></div>
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label fw-semibold small">ระดับการศึกษา *</label><input type="text" name="education_level" class="form-control" placeholder="ปวช. / ปวส." required></div>
            <div class="col-md-6"><label class="form-label fw-semibold small">ระยะเวลาการศึกษา *</label><input type="text" name="duration" class="form-control" placeholder="3 ปี / 2 ปี" required></div>
        </div>
        <div class="mb-3"><label class="form-label fw-semibold small">รายละเอียดหลักสูตรและรายวิชา *</label><textarea name="description" rows="4" class="form-control" required></textarea></div>
        <div class="mb-4"><label class="form-label fw-semibold small">ข้อมูลการรับสมัคร / คุณสมบัติผู้สมัคร</label><textarea name="admission_info" rows="3" class="form-control"></textarea></div>
        <button type="submit" class="btn btn-cd-blue btn-sm">บันทึกหลักสูตร</button>
        <a href="<?= e(url('admin/curriculum/index.php')) ?>" class="btn btn-outline-secondary btn-sm">ยกเลิก</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
