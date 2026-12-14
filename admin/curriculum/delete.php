<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
    if ($id > 0) {
        $stmt = getDB()->prepare('DELETE FROM curriculum WHERE curriculum_id = :id');
        $stmt->execute([':id' => $id]);
        set_flash('success', 'ลบหลักสูตรเรียบร้อยแล้ว');
    }
}
redirect('admin/curriculum/index.php');
