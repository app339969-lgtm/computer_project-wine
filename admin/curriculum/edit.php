<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$pdo = getDB();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$stmt = $pdo->prepare('SELECT * FROM curriculum WHERE curriculum_id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$c = $stmt->fetch();
if (!$c) {
    set_flash('danger', 'ไม่พบข้อมูลหลักสูตร');
    redirect('admin/curriculum/index.php');
}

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
            $upd = $pdo->prepare(
                'UPDATE curriculum SET curriculum_name=:name, education_level=:lvl, description=:desc, duration=:dur, admission_info=:adm WHERE curriculum_id=:id'
            );
            $upd->execute([
                ':name' => $name, ':lvl' => $level, ':desc' => $description, ':dur' => $duration, ':adm' => $admission, ':id' => $id,
            ]);
            set_flash('success', 'แก้ไขหลักสูตรเรียบร้อยแล้ว');
            redirect('admin/curriculum/index.php');
        }
    }
}

$adminTitle = 'แก้ไขข้อมูลหลักสูตร';
$adminActive = 'curriculum';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="cd-card p-4" style="max-width: 720px;">
    <?php if ($error !== ''): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
    <form method="POST">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label fw-semibold small">ชื่อหลักสูตร *</label><input type="text" name="curriculum_name" class="form-control" required value="<?= e($c['curriculum_name']) ?>"></div>
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label fw-semibold small">ระดับการศึกษา *</label><input type="text" name="education_level" class="form-control" required value="<?= e($c['education_level']) ?>"></div>
            <div class="col-md-6"><label class="form-label fw-semibold small">ระยะเวลาการศึกษา *</label><input type="text" name="duration" class="form-control" required value="<?= e($c['duration']) ?>"></div>
        </div>
        <div class="mb-3"><label class="form-label fw-semibold small">รายละเอียดหลักสูตรและรายวิชา *</label><textarea name="description" rows="4" class="form-control" required><?= e($c['description']) ?></textarea></div>
        <div class="mb-4"><label class="form-label fw-semibold small">ข้อมูลการรับสมัคร / คุณสมบัติผู้สมัคร</label><textarea name="admission_info" rows="3" class="form-control"><?= e($c['admission_info']) ?></textarea></div>
        <button type="submit" class="btn btn-cd-blue btn-sm">บันทึกการแก้ไข</button>
        <a href="<?= e(url('admin/curriculum/index.php')) ?>" class="btn btn-outline-secondary btn-sm">ยกเลิก</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
