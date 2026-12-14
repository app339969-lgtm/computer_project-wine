<?php
declare(strict_types=1);

require_once __DIR__ . '/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'คำขอไม่ถูกต้องหรือหมดอายุ');
    redirect('/admin/curriculum.php');
}

$pdo = getDB();
if (!$pdo) {
    set_flash('danger', 'ไม่สามารถเชื่อมต่อฐานข้อมูล MySQL ได้');
    redirect('/admin/curriculum.php');
}

$action = $_POST['action'] ?? '';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;

if ($action === 'delete' && $id > 0) {
    $stmt = $pdo->prepare('DELETE FROM curriculum WHERE id = :id');
    $stmt->execute([':id' => $id]);
    set_flash('success', 'ลบข้อมูลหลักสูตรเรียบร้อยแล้ว');
    redirect('/admin/curriculum.php');
}

$code            = trim($_POST['code'] ?? '');
$title           = trim($_POST['title'] ?? '');
$level           = trim($_POST['level'] ?? '');
$duration        = trim($_POST['duration'] ?? '');
$description     = trim($_POST['description'] ?? '');
$subjectsSummary = trim($_POST['subjects_summary'] ?? '');
$coordinatorId   = filter_input(INPUT_POST, 'coordinator_id', FILTER_VALIDATE_INT) ?: null;

if ($code === '' || $title === '' || $level === '' || $duration === '' || $description === '') {
    set_flash('danger', 'กรุณากรอกข้อมูลหลักสูตรที่จำเป็นให้ครบถ้วน');
    redirect('/admin/curriculum.php');
}

if ($action === 'create') {
    $stmt = $pdo->prepare(
        'INSERT INTO curriculum (code, title, level, duration, description, subjects_summary, coordinator_id)
         VALUES (:code, :title, :level, :duration, :description, :subjects_summary, :coordinator_id)'
    );
    $stmt->execute([
        ':code'             => $code,
        ':title'            => $title,
        ':level'            => $level,
        ':duration'         => $duration,
        ':description'      => $description,
        ':subjects_summary' => $subjectsSummary,
        ':coordinator_id'   => $coordinatorId,
    ]);
    set_flash('success', 'เพิ่มข้อมูลหลักสูตรเรียบร้อยแล้ว');
} elseif ($action === 'update' && $id > 0) {
    $stmt = $pdo->prepare(
        'UPDATE curriculum
         SET code = :code, title = :title, level = :level, duration = :duration,
             description = :description, subjects_summary = :subjects_summary, coordinator_id = :coordinator_id
         WHERE id = :id'
    );
    $stmt->execute([
        ':code'             => $code,
        ':title'            => $title,
        ':level'            => $level,
        ':duration'         => $duration,
        ':description'      => $description,
        ':subjects_summary' => $subjectsSummary,
        ':coordinator_id'   => $coordinatorId,
        ':id'               => $id,
    ]);
    set_flash('success', 'อัปเดตข้อมูลหลักสูตรเรียบร้อยแล้ว');
}

redirect('/admin/curriculum.php');
