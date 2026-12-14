<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/contact.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'การยืนยันความปลอดภัยไม่ถูกต้อง กรุณาลองใหม่อีกครั้ง');
    redirect('/contact.php');
}

$senderName  = trim($_POST['sender_name'] ?? '');
$senderEmail = trim($_POST['sender_email'] ?? '');
$phone       = trim($_POST['phone'] ?? '');
$subject     = trim($_POST['subject'] ?? '');
$message     = trim($_POST['message'] ?? '');

if ($senderName === '' || !filter_var($senderEmail, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
    set_flash('danger', 'กรุณากรอกข้อมูลที่จำเป็นให้ครบถ้วนและถูกต้อง');
    redirect('/contact.php');
}

$pdo = getDB();
if (!$pdo) {
    set_flash('warning', 'ระบบอยู่ในโหมด Demo (ยังไม่ได้เชื่อมต่อ MySQL) จึงยังไม่สามารถบันทึกข้อความลงฐานข้อมูลได้');
    redirect('/contact.php');
}

$stmt = $pdo->prepare(
    'INSERT INTO contacts (sender_name, sender_email, phone, subject, message)
     VALUES (:name, :email, :phone, :subject, :message)'
);
$stmt->execute([
    ':name'    => $senderName,
    ':email'   => $senderEmail,
    ':phone'   => $phone,
    ':subject' => $subject,
    ':message' => $message,
]);

set_flash('success', 'ส่งข้อความเรียบร้อยแล้ว เจ้าหน้าที่จะติดต่อกลับโดยเร็วที่สุด');
redirect('/contact.php');
