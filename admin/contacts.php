<?php
declare(strict_types=1);

require_once __DIR__ . '/../backend/auth_check.php';

$pdo = getDB();

if ($pdo && $_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
    $action = $_POST['action'] ?? '';
    if ($action === 'mark_read' && $id > 0) {
        $stmt = $pdo->prepare('UPDATE contacts SET is_read = 1, handled_by = :admin_id WHERE id = :id');
        $stmt->execute([':admin_id' => (int) $_SESSION['admin_id'], ':id' => $id]);
        set_flash('success', 'ทำเครื่องหมายว่าอ่านแล้ว');
    } elseif ($action === 'delete' && $id > 0) {
        $stmt = $pdo->prepare('DELETE FROM contacts WHERE id = :id');
        $stmt->execute([':id' => $id]);
        set_flash('success', 'ลบข้อความเรียบร้อยแล้ว');
    }
    redirect('/admin/contacts.php');
}

$adminTitle = 'ข้อความติดต่อจากผู้เยี่ยมชม';
$contacts = $pdo ? $pdo->query(
    'SELECT c.*, a.full_name AS admin_name
     FROM contacts c
     LEFT JOIN admins a ON c.handled_by = a.id
     ORDER BY c.is_read ASC, c.created_at DESC'
)->fetchAll() : [];

require_once __DIR__ . '/includes/header.php';
?>

<div class="cd-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>สถานะ</th>
                    <th>ผู้ส่ง</th>
                    <th>หัวข้อ / ข้อความ</th>
                    <th>วันที่ส่ง</th>
                    <th class="text-end">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($contacts)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">ยังไม่มีข้อความติดต่อ</td></tr>
                <?php else: ?>
                    <?php foreach ($contacts as $c): ?>
                        <tr>
                            <td>
                                <?php if ((int) $c['is_read'] === 0): ?>
                                    <span class="badge bg-danger">ยังไม่อ่าน</span>
                                <?php else: ?>
                                    <span class="badge bg-success">อ่านแล้ว</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= e($c['sender_name']) ?></div>
                                <div class="small text-muted"><?= e($c['sender_email']) ?></div>
                                <?php if (!empty($c['phone'])): ?>
                                    <div class="small text-muted"><?= e($c['phone']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= e($c['subject']) ?></div>
                                <div class="small text-muted"><?= nl2br(e($c['message'])) ?></div>
                            </td>
                            <td class="small text-muted"><?= format_date_th($c['created_at']) ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <?php if ((int) $c['is_read'] === 0): ?>
                                        <form method="POST" action="/admin/contacts.php">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="mark_read">
                                            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-success">อ่านแล้ว</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" action="/admin/contacts.php" onsubmit="return confirm('ยืนยันการลบข้อความนี้?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
