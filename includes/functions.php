<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    return BASE_URL . ($clean === '' ? '/' : '/' . $clean);
}

function image_src(?string $path, string $fallback = ''): string
{
    if (empty($path)) {
        return $fallback;
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return url($path);
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function redirect(string $path): never
{
    $target = preg_match('#^https?://#i', $path) ? $path : url($path);
    header('Location: ' . $target);
    exit;
}

function make_slug(string $text): string
{
    $slug = trim($text);
    $slug = preg_replace('/[^\p{L}\p{N}\s-]+/u', '', $slug) ?? '';
    $slug = preg_replace('/[\s-]+/', '-', $slug) ?? '';
    $slug = trim(mb_strtolower($slug, 'UTF-8'), '-');
    return ($slug !== '' ? $slug : 'news') . '-' . substr((string) time(), -4);
}

function format_date_th(?string $dateStr): string
{
    if (empty($dateStr)) {
        return '-';
    }
    $ts = strtotime($dateStr);
    if ($ts === false) {
        return e($dateStr);
    }
    $months = [
        1 => 'ม.ค.', 2 => 'ก.พ.', 3 => 'มี.ค.', 4 => 'เม.ย.',
        5 => 'พ.ค.', 6 => 'มิ.ย.', 7 => 'ก.ค.', 8 => 'ส.ค.',
        9 => 'ก.ย.', 10 => 'ต.ค.', 11 => 'พ.ย.', 12 => 'ธ.ค.',
    ];
    return date('j', $ts) . ' ' . ($months[(int) date('n', $ts)] ?? '') . ' ' . ((int) date('Y', $ts) + 543);
}

function upload_image(array $file, string $subDir, string $existingPath = ''): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => $existingPath, 'error' => ''];
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'path' => $existingPath, 'error' => 'เกิดข้อผิดพลาดในการอัปโหลดไฟล์'];
    }
    if (($file['size'] ?? 0) > MAX_UPLOAD_SIZE) {
        return ['ok' => false, 'path' => $existingPath, 'error' => 'ไฟล์รูปภาพต้องมีขนาดไม่เกิน 3 MB'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset(ALLOWED_IMAGE_MIMES[$mime])) {
        return ['ok' => false, 'path' => $existingPath, 'error' => 'รองรับเฉพาะไฟล์ JPG, PNG, WEBP และ GIF เท่านั้น'];
    }

    $targetDir = UPLOAD_PATH . '/' . $subDir;
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $ext = ALLOWED_IMAGE_MIMES[$mime];
    $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $targetDir . '/' . $filename)) {
        return ['ok' => false, 'path' => $existingPath, 'error' => 'ไม่สามารถบันทึกไฟล์ลงโฟลเดอร์ uploads ได้'];
    }

    return ['ok' => true, 'path' => 'uploads/' . $subDir . '/' . $filename, 'error' => ''];
}
