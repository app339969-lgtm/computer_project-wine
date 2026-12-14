<?php
declare(strict_types=1);

require_once __DIR__ . '/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'คำขอไม่ถูกต้องหรือหมดอายุ');
    redirect('/admin/news.php');
}

$pdo = getDB();
if (!$pdo) {
    set_flash('danger', 'ไม่สามารถเชื่อมต่อฐานข้อมูล MySQL ได้');
    redirect('/admin/news.php');
}

$action = $_POST['action'] ?? '';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;

if ($action === 'delete' && $id > 0) {
    $stmt = $pdo->prepare('DELETE FROM news WHERE id = :id');
    $stmt->execute([':id' => $id]);
    set_flash('success', 'ลบข่าวประชาสัมพันธ์เรียบร้อยแล้ว');
    redirect('/admin/news.php');
}

$title       = trim($_POST['title'] ?? '');
$category    = trim($_POST['category'] ?? 'ประชาสัมพันธ์');
$summary     = trim($_POST['summary'] ?? '');
$content     = trim($_POST['content'] ?? '');
$imageUrl    = trim($_POST['image_url'] ?? '');
$isPublished = isset($_POST['is_published']) ? 1 : 0;

if ($title === '' || $summary === '' || $content === '') {
    set_flash('danger', 'กรุณากรอกหัวข้อ สรุปย่อ และเนื้อหาข่าวให้ครบถ้วน');
    redirect('/admin/news.php');
}

if (!empty($_FILES['image_file']['name'])) {
    $upload = handle_image_upload($_FILES['image_file'], 'news', $imageUrl);
    if (!$upload['ok']) {
        set_flash('danger', $upload['error']);
        redirect('/admin/news.php');
    }
    $imageUrl = $upload['path'];
}

if ($action === 'create') {
    $slug = make_slug($title) . '-' . substr((string) time(), -4);
    $stmt = $pdo->prepare(
        'INSERT INTO news (title, slug, category, summary, content, image_url, is_published, author_id, published_at)
         VALUES (:title, :slug, :category, :summary, :content, :image_url, :is_published, :author_id, NOW())'
    );
    $stmt->execute([
        ':title'        => $title,
        ':slug'         => $slug,
        ':category'     => $category,
        ':summary'      => $summary,
        ':content'      => $content,
        ':image_url'    => $imageUrl,
        ':is_published' => $isPublished,
        ':author_id'    => (int) $_SESSION['admin_id'],
    ]);
    set_flash('success', 'เพิ่มข่าวประชาสัมพันธ์เรียบร้อยแล้ว');
} elseif ($action === 'update' && $id > 0) {
    $stmt = $pdo->prepare(
        'UPDATE news
         SET title = :title, category = :category, summary = :summary, content = :content,
             image_url = :image_url, is_published = :is_published
         WHERE id = :id'
    );
    $stmt->execute([
        ':title'        => $title,
        ':category'     => $category,
        ':summary'      => $summary,
        ':content'      => $content,
        ':image_url'    => $imageUrl,
        ':is_published' => $isPublished,
        ':id'           => $id,
    ]);
    set_flash('success', 'อัปเดตข่าวประชาสัมพันธ์เรียบร้อยแล้ว');
}

redirect('/admin/news.php');
