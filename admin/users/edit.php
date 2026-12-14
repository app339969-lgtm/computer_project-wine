<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$pdo = getDB();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$stmt = $pdo->prepare('SELECT admin_id, username, full_name, role FROM admins WHERE admin_id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$u = $stmt->fetch();
if (!$u) {
    set_flash('danger', 'ไม่พบบัญชีผู้ดูแล');
    redirect('admin/users/index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'CSRF Token ไม่ถูกต้อง';
    } else {
        $fullName = trim($_POST['full_name'] ?? '');
        $role = trim($_POST['role'] ?? 'Admin');
        $newPassword = $_POST['new_password'] ?? '';

        if ($fullName === '') {
            $error = 'กรุณากรอกชื่อผู้ดูแล';
        } else {
            if ($newPassword !== '') {
                $upd = $pdo->prepare('UPDATE admins SET full_name=:fn, role=:r, password=:p WHERE admin_id=:id');
                $upd->execute([':fn' => $fullName, ':r' => $role, ':p' => password_hash($newPassword, PASSWORD_DEFAULT), ':id' => $id]);
            } else {
                $upd = $pdo->prepare('UPDATE admins SET full_name=:fn, role=:r WHERE admin_id=:id');
                $upd->execute([':fn' => $fullName, ':r' => $role, ':id' => $id]);
            }
            set_flash('success', 'แก้ไขบัญชีผู้ดูแลเรียบร้อยแล้ว');
            redirect('admin/users/index.php');
        }
    }
}

$adminTitle = 'แก้ไขบัญชีผู้ดูแล';
$adminActive = 'users';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="cd-card p-4" style="max-width: 600px;">
    <?php if ($error !== ''): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
    <form method="POST">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label fw-semibold small">Username</label><input type="text" class="form-control" value="<?= e($u['username']) ?>" disabled></div>
        <div class="mb-3"><label class="form-label fw-semibold small">ชื่อ-นามสกุล *</label><input type="text" name="full_name" class="form-control" required value="<?= e($u['full_name']) ?>"></div>
        <div class="mb-3"><label class="form-label fw-semibold small">รหัสผ่านใหม่ (เว้นว่างหากไม่ต้องการเปลี่ยน)</label><input type="password" name="new_password" class="form-control"></div>
        <div class="mb-4"><label class="form-label fw-semibold small">สิทธิ์การใช้งาน</label><select name="role" class="form-select"><?php foreach (['Super Admin', 'Admin', 'Editor'] as $r): ?><option value="<?= e($r) ?>" <?= $u['role'] === $r ? 'selected' : '' ?>><?= e($r) ?></option><?php endforeach; ?></select></div>
        <button type="submit" class="btn btn-cd-blue btn-sm">บันทึกการแก้ไข</button>
        <a href="<?= e(url('admin/users/index.php')) ?>" class="btn btn-outline-secondary btn-sm">ยกเลิก</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
