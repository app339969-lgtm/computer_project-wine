<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'CSRF Token ไม่ถูกต้อง';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $fullName = trim($_POST['full_name'] ?? '');
        $role = trim($_POST['role'] ?? 'admin');

        if ($username === '' || $password === '' || $fullName === '') {
            $error = 'กรุณากรอกข้อมูลให้ครบถ้วน';
        } else {
            $pdo = getDB();
            $chk = $pdo->prepare('SELECT COUNT(*) FROM admins WHERE username = :u');
            $chk->execute([':u' => $username]);
            if ((int) $chk->fetchColumn() > 0) {
                $error = 'ชื่อผู้ใช้นี้มีอยู่ในระบบแล้ว';
            } else {
                $stmt = $pdo->prepare('INSERT INTO admins (username, password, full_name, role) VALUES (:u, :p, :fn, :r)');
                $stmt->execute([
                    ':u'  => $username,
                    ':p'  => password_hash($password, PASSWORD_DEFAULT),
                    ':fn' => $fullName,
                    ':r'  => $role,
                ]);
                set_flash('success', 'เพิ่มบัญชีผู้ดูแลเรียบร้อยแล้ว');
                redirect('admin/users/index.php');
            }
        }
    }
}

$adminTitle = 'เพิ่มบัญชีผู้ดูแล';
$adminActive = 'users';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="cd-card p-4" style="max-width: 600px;">
    <?php if ($error !== ''): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
    <form method="POST">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label fw-semibold small">Username *</label><input type="text" name="username" class="form-control" required></div>
        <div class="mb-3"><label class="form-label fw-semibold small">รหัสผ่าน *</label><input type="password" name="password" class="form-control" required></div>
        <div class="mb-3"><label class="form-label fw-semibold small">ชื่อ-นามสกุล *</label><input type="text" name="full_name" class="form-control" required></div>
        <div class="mb-4"><label class="form-label fw-semibold small">สิทธิ์การใช้งาน</label><select name="role" class="form-select"><option value="Super Admin">Super Admin</option><option value="Admin">Admin</option><option value="Editor">Editor</option></select></div>
        <button type="submit" class="btn btn-cd-blue btn-sm">บันทึกบัญชี</button>
        <a href="<?= e(url('admin/users/index.php')) ?>" class="btn btn-outline-secondary btn-sm">ยกเลิก</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
