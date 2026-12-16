<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

if (is_logged_in()) {
    redirect('admin/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'การยืนยันความปลอดภัยไม่ถูกต้อง กรุณาลองใหม่';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน';
        } else {
            $pdo = getDB();
            $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = :u LIMIT 1');
            $stmt->execute([':u' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int) $admin['admin_id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_full_name'] = $admin['full_name'];
                $_SESSION['admin_role'] = $admin['role'];
                redirect('admin/dashboard.php');
            } else {
                $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
            }
        }
    }
}

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบผู้ดูแล | <?= e(SITE_NAME) ?></title>
    <link rel="icon" type="image/png" href="<?= e(url('assets/images/logo.png?v=2')) ?>">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= e(url('assets/css/style.css?v=2')) ?>" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
<div class="container" style="max-width: 420px;">
    <div class="cd-card p-4 p-md-5">
        <div class="text-center mb-4">
            <span class="cd-brand-logo-wrap mx-auto mb-3" style="width: 68px; height: 68px;">
                <img src="<?= e(url('assets/images/logo.png?v=2')) ?>" alt="<?= e(SITE_NAME) ?>" class="cd-brand-logo">
            </span>
            <h4 class="fw-bold text-cd-blue mb-1">เข้าสู่ระบบผู้ดูแลเว็บไซต์</h4>
            <p class="small text-muted mb-0"><?= e(SITE_NAME) ?></p>
        </div>
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?> small"><?= e($flash['message']) ?></div>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger small"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="POST" action="<?= e(url('admin/login.php')) ?>" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label fw-semibold small">ชื่อผู้ใช้ (Username)</label>
                <input type="text" name="username" class="form-control" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold small">รหัสผ่าน (Password)</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-cd-blue">เข้าสู่ระบบ</button>
                <a href="<?= e(url('index.php')) ?>" class="btn btn-outline-secondary btn-sm">กลับหน้าแรกเว็บไซต์</a>
            </div>
        </form>
    </div>
</div>
<script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body>
</html>
