<?php
declare(strict_types=1);

require_once __DIR__ . '/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'คำขอไม่ถูกต้องหรือหมดอายุ');
    redirect('/admin/teachers.php');
}

$pdo = getDB();
if (!$pdo) {
    set_flash('danger', 'ไม่สามารถเชื่อมต่อฐานข้อมูล MySQL ได้');
    redirect('/admin/teachers.php');
}

$action = $_POST['action'] ?? '';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;

if ($action === 'delete' && $id > 0) {
    $stmt = $pdo->prepare('DELETE FROM teachers WHERE id = :id');
    $stmt->execute([':id' => $id]);
    set_flash('success', 'ลบข้อมูลครูผู้สอนเรียบร้อยแล้ว');
    redirect('/admin/teachers.php');
}

$fullName     = trim($_POST['full_name'] ?? '');
$position     = trim($_POST['position'] ?? '');
$specialty    = trim($_POST['specialty'] ?? '');
$education    = trim($_POST['education'] ?? '');
$email        = trim($_POST['email'] ?? '');
$phone        = trim($_POST['phone'] ?? '');
$photoUrl     = trim($_POST['photo_url'] ?? '');
$displayOrder = filter_input(INPUT_POST, 'display_order', FILTER_VALIDATE_INT) ?: 0;

if ($fullName === '' || $position === '' || $specialty === '') {
    set_flash('danger', 'กรุณากรอกชื่อ ตำแหน่ง และความเชี่ยวชาญให้ครบถ้วน');
    redirect('/admin/teachers.php');
}

if (!empty($_FILES['photo_file']['name'])) {
    $upload = handle_image_upload($_FILES['photo_file'], 'teachers', $photoUrl);
    if (!$upload['ok']) {
        set_flash('danger', $upload['error']);
        redirect('/admin/teachers.php');
    }
    $photoUrl = $upload['path'];
}

if ($action === 'create') {
    $stmt = $pdo->prepare(
        'INSERT INTO teachers (full_name, position, specialty, education, email, phone, photo_url, display_order)
         VALUES (:full_name, :position, :specialty, :education, :email, :phone, :photo_url, :display_order)'
    );
    $stmt->execute([
        ':full_name'     => $fullName,
        ':position'      => $position,
        ':specialty'     => $specialty,
        ':education'     => $education,
        ':email'         => $email,
        ':phone'         => $phone,
        ':photo_url'     => $photoUrl,
        ':display_order' => $displayOrder,
    ]);
    set_flash('success', 'เพิ่มข้อมูลครูผู้สอนเรียบร้อยแล้ว');
} elseif ($action === 'update' && $id > 0) {
    $stmt = $pdo->prepare(
        'UPDATE teachers
         SET full_name = :full_name, position = :position, specialty = :specialty, education = :education,
             email = :email, phone = :phone, photo_url = :photo_url, display_order = :display_order
         WHERE id = :id'
    );
    $stmt->execute([
        ':full_name'     => $fullName,
        ':position'      => $position,
        ':specialty'     => $specialty,
        ':education'     => $education,
        ':email'         => $email,
        ':phone'         => $phone,
        ':photo_url'     => $photoUrl,
        ':display_order' => $displayOrder,
        ':id'            => $id,
    ]);
    set_flash('success', 'อัปเดตข้อมูลครูผู้สอนเรียบร้อยแล้ว');
}

redirect('/admin/teachers.php');
