<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$adminTitle = 'จัดการบัญชีผู้ดูแลระบบ';
$adminActive = 'users';
$users = getDB()->query('SELECT admin_id, username, full_name, role, created_at FROM admins ORDER BY admin_id ASC')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">ทั้งหมด <?= count($users) ?> บัญชี</span>
    <a href="<?= e(url('admin/users/create.php')) ?>" class="btn btn-cd-blue btn-sm"><i class="fa-solid fa-plus me-1"></i>เพิ่มผู้ดูแล</a>
</div>

<div class="cd-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead><tr><th>Username</th><th>ชื่อผู้ดูแล</th><th>สิทธิ์การใช้งาน</th><th>วันที่สร้าง</th><th class="text-end">จัดการ</th></tr></thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($u['username']) ?></td>
                        <td><?= e($u['full_name']) ?></td>
                        <td><span class="badge bg-primary"><?= e($u['role']) ?></span></td>
                        <td><?= format_date_th($u['created_at']) ?></td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="<?= e(url('admin/users/edit.php?id=' . (int) $u['admin_id'])) ?>" class="btn btn-sm btn-outline-primary" title="แก้ไข"><i class="fa-solid fa-pen"></i></a>
                                <?php if ((int) $u['admin_id'] !== (int) $_SESSION['admin_id']): ?>
                                    <form action="<?= e(url('admin/users/delete.php')) ?>" method="POST" class="d-inline js-delete-form" data-item-name="<?= e($u['full_name']) ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $u['admin_id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="ลบ"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
