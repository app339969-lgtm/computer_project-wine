<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
    if ($id > 0 && $id !== (int) $_SESSION['admin_id']) {
        $stmt = getDB()->prepare('DELETE FROM admins WHERE admin_id = :id');
        $stmt->execute([':id' => $id]);
        set_flash('success', 'ลบบัญชีผู้ดูแลเรียบร้อยแล้ว');
    }
}
redirect('admin/users/index.php');
