<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'คำขอไม่ถูกต้อง');
    redirect('admin/teachers/index.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
$dir = $_POST['dir'] ?? '';

if ($id <= 0 || !in_array($dir, ['up', 'down'], true)) {
    redirect('admin/teachers/index.php');
}

$pdo = getDB();
$rows = $pdo->query('SELECT teacher_id, sort_order FROM teachers ORDER BY sort_order ASC, teacher_id ASC')->fetchAll();

// Normalize sort_order sequentially if any duplicates or zeros exist
$pdo->beginTransaction();
try {
    $normStmt = $pdo->prepare('UPDATE teachers SET sort_order = :ord WHERE teacher_id = :id');
    foreach ($rows as $idx => $r) {
        $seq = $idx + 1;
        $rows[$idx]['sort_order'] = $seq;
        $normStmt->execute([':ord' => $seq, ':id' => (int) $r['teacher_id']]);
    }

    $currentIndex = null;
    foreach ($rows as $idx => $r) {
        if ((int) $r['teacher_id'] === $id) {
            $currentIndex = $idx;
            break;
        }
    }

    if ($currentIndex !== null) {
        $swapIndex = $dir === 'up' ? $currentIndex - 1 : $currentIndex + 1;
        if (isset($rows[$swapIndex])) {
            $cur = $rows[$currentIndex];
            $target = $rows[$swapIndex];

            $upd = $pdo->prepare('UPDATE teachers SET sort_order = :ord WHERE teacher_id = :id');
            $upd->execute([':ord' => $target['sort_order'], ':id' => (int) $cur['teacher_id']]);
            $upd->execute([':ord' => $cur['sort_order'], ':id' => (int) $target['teacher_id']]);
        }
    }

    $pdo->commit();
    set_flash('success', 'สลับลำดับบุคลากรเรียบร้อยแล้ว');
} catch (Throwable $e) {
    $pdo->rollBack();
    set_flash('danger', 'ไม่สามารถสลับลำดับได้');
}

redirect('admin/teachers/index.php');
