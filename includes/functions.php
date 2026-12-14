<?php
declare(strict_types=1);

/**
 * Escape HTML output to prevent XSS attacks.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Generate or retrieve the current session CSRF token.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify submitted CSRF token.
 */
function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Store a one-time flash message in session.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Retrieve and clear the flash message.
 */
function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Redirect safely and exit.
 */
function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

/**
 * Create a URL-safe slug from text.
 */
function make_slug(string $text): string
{
    $slug = trim($text);
    $slug = preg_replace('/[^\p{L}\p{N}\s-]+/u', '', $slug) ?? '';
    $slug = preg_replace('/[\s-]+/', '-', $slug) ?? '';
    $slug = trim(mb_strtolower($slug, 'UTF-8'), '-');
    return $slug !== '' ? $slug : 'news-' . time();
}

/**
 * Format Thai-friendly date string.
 */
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
    $d = (int) date('j', $ts);
    $m = $months[(int) date('n', $ts)] ?? '';
    $y = (int) date('Y', $ts) + 543;
    return "$d $m $y";
}

/**
 * Validate and store uploaded image securely.
 * Returns ['ok' => bool, 'path' => string, 'error' => string].
 */
function handle_image_upload(array $file, string $subDir, string $existingUrl = ''): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => $existingUrl, 'error' => ''];
    }

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'path' => $existingUrl, 'error' => 'เกิดข้อผิดพลาดในการอัปโหลดไฟล์'];
    }

    if (($file['size'] ?? 0) > MAX_UPLOAD_SIZE) {
        return ['ok' => false, 'path' => $existingUrl, 'error' => 'ไฟล์รูปภาพต้องมีขนาดไม่เกิน 2 MB'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset(ALLOWED_IMAGE_MIMES[$mime])) {
        return ['ok' => false, 'path' => $existingUrl, 'error' => 'รองรับเฉพาะไฟล์ JPG, PNG และ WEBP เท่านั้น'];
    }

    $targetDir = UPLOAD_BASE_PATH . '/' . $subDir;
    if (!is_dir($targetDir) && !@mkdir($targetDir, 0755, true)) {
        return [
            'ok' => false,
            'path' => $existingUrl,
            'error' => 'ไม่สามารถเขียนไฟล์ลงเซิร์ฟเวอร์นี้ได้ (Read-only filesystem) กรุณาใช้ช่อง URL รูปภาพแทน',
        ];
    }

    $ext = ALLOWED_IMAGE_MIMES[$mime];
    $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $destPath = $targetDir . '/' . $filename;

    if (!@move_uploaded_file($file['tmp_name'], $destPath)) {
        return [
            'ok' => false,
            'path' => $existingUrl,
            'error' => 'ไม่สามารถบันทึกไฟล์รูปภาพได้ กรุณาใช้ช่อง URL รูปภาพแทน',
        ];
    }

    return ['ok' => true, 'path' => '/assets/uploads/' . $subDir . '/' . $filename, 'error' => ''];
}

/**
 * Sample fallback data when MySQL is not yet connected (Demo Mode).
 */
function get_sample_data(string $table): array
{
    return match ($table) {
        'teachers' => [
            [
                'id' => 1,
                'full_name' => 'อ.ดร.สมชาย ใจดี',
                'position' => 'หัวหน้าแผนกวิชาคอมพิวเตอร์',
                'specialty' => 'วิศวกรรมซอฟต์แวร์, ระบบฐานข้อมูล และ Cloud Computing',
                'education' => 'ปร.ด. วิทยาการคอมพิวเตอร์',
                'email' => 'somchai@compdept.ac.th',
                'phone' => '02-123-4567 ต่อ 101',
                'photo_url' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80',
            ],
            [
                'id' => 2,
                'full_name' => 'อ.วิภาวรรณ ศรีสุข',
                'position' => 'อาจารย์ประจำสาขาเทคโนโลยีสารสนเทศ',
                'specialty' => 'การพัฒนาเว็บแอปพลิเคชัน, UI/UX Design และ PHP/MySQL',
                'education' => 'วท.ม. เทคโนโลยีสารสนเทศ',
                'email' => 'wipawan@compdept.ac.th',
                'phone' => '02-123-4567 ต่อ 102',
                'photo_url' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&q=80',
            ],
            [
                'id' => 3,
                'full_name' => 'อ.กิตติพงษ์ รักเรียน',
                'position' => 'อาจารย์ประจำสาขาเครือข่ายและความปลอดภัย',
                'specialty' => 'Network Administration, Cybersecurity และ IoT',
                'education' => 'วศ.ม. วิศวกรรมคอมพิวเตอร์',
                'email' => 'kittipong@compdept.ac.th',
                'phone' => '02-123-4567 ต่อ 103',
                'photo_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80',
            ],
        ],
        'curriculum' => [
            [
                'id' => 1,
                'code' => 'IT-VC-2567',
                'title' => 'สาขาวิชาเทคโนโลยีสารสนเทศ (ปวช.)',
                'level' => 'ปวช.',
                'duration' => '3 ปี',
                'description' => 'มุ่งเน้นการสร้างพื้นฐานด้านคอมพิวเตอร์ การเขียนโปรแกรมเบื้องต้น การพัฒนาเว็บไซต์ และระบบเครือข่ายพื้นฐาน',
                'subjects_summary' => 'การเขียนโปรแกรมเบื้องต้น, การพัฒนาเว็บด้วย HTML/CSS/PHP, ระบบฐานข้อมูลเบื้องต้น, เครือข่ายคอมพิวเตอร์',
                'coordinator_name' => 'อ.วิภาวรรณ ศรีสุข',
            ],
            [
                'id' => 2,
                'code' => 'IT-HVC-2567',
                'title' => 'สาขาวิชาเทคโนโลยีสารสนเทศ (ปวส.)',
                'level' => 'ปวส.',
                'duration' => '2 ปี',
                'description' => 'เจาะลึกการพัฒนาเว็บแอปพลิเคชันเต็มรูปแบบ การจัดการฐานข้อมูลระดับองค์กร ความมั่นคงปลอดภัยไซเบอร์ และโครงงานนวัตกรรมซอฟต์แวร์',
                'subjects_summary' => 'Full-Stack Web Development (PHP & MySQL), Network Security, Mobile App, IoT Systems',
                'coordinator_name' => 'อ.ดร.สมชาย ใจดี',
            ],
            [
                'id' => 3,
                'code' => 'CS-HVC-2567',
                'title' => 'สาขาวิชาคอมพิวเตอร์ธุรกิจและดิจิทัล (ปวส.)',
                'level' => 'ปวส.',
                'duration' => '2 ปี',
                'description' => 'ผสานความรู้ด้านเทคโนโลยีสารสนเทศและการบริหารธุรกิจดิจิทัล การวิเคราะห์ข้อมูล และระบบสารสนเทศเพื่อการจัดการ',
                'subjects_summary' => 'ระบบสารสนเทศเพื่อการจัดการ, E-Commerce & Digital Marketing, การวิเคราะห์ข้อมูลธุรกิจ',
                'coordinator_name' => 'อ.กิตติพงษ์ รักเรียน',
            ],
        ],
        'news' => [
            [
                'id' => 1,
                'title' => 'เปิดรับสมัครนักศึกษาใหม่ แผนกวิชาคอมพิวเตอร์ ประจำปีการศึกษา 2569',
                'slug' => 'open-admission-2569',
                'category' => 'ประชาสัมพันธ์',
                'summary' => 'แผนกวิชาคอมพิวเตอร์เปิดรับสมัครนักศึกษาระดับ ปวช. และ ปวส. สาขาเทคโนโลยีสารสนเทศ พร้อมห้องปฏิบัติการทันสมัย',
                'content' => '<p>แผนกวิชาคอมพิวเตอร์เปิดรับสมัครนักศึกษาใหม่ประจำปีการศึกษา 2569 ทั้งในระดับ ปวช. และ ปวส. ผู้เรียนจะได้ฝึกปฏิบัติจริงในห้องปฏิบัติการคอมพิวเตอร์ความเร็วสูง</p>',
                'image_url' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80',
                'views' => 142,
                'published_at' => date('Y-m-d H:i:s'),
                'author_name' => 'ผู้ดูแลระบบ แผนกวิชาคอมพิวเตอร์',
            ],
            [
                'id' => 2,
                'title' => 'นักศึกษาแผนกคอมพิวเตอร์คว้ารางวัลชนะเลิศการแข่งขันทักษะพัฒนาเว็บไซต์',
                'slug' => 'web-skills-award-2026',
                'category' => 'ผลงานนักศึกษา',
                'summary' => 'ทีมนักศึกษาชั้น ปวส.2 คว้ารางวัลเหรียญทองระดับภาค จากผลงานระบบบริหารจัดการข้อมูลอัจฉริยะ',
                'content' => '<p>ขอแสดงความยินดีกับทีมตัวแทนนักศึกษาแผนกวิชาคอมพิวเตอร์ ที่ได้รับรางวัลชนะเลิศอันดับ 1 การแข่งขันทักษะวิชาชีพ สาขาการพัฒนาเว็บไซต์และระบบฐานข้อมูล</p>',
                'image_url' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80',
                'views' => 98,
                'published_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
                'author_name' => 'ผู้ดูแลระบบ แผนกวิชาคอมพิวเตอร์',
            ],
            [
                'id' => 3,
                'title' => 'อบรมเชิงปฏิบัติการ Cybersecurity & Cloud Fundamentals สำหรับนักศึกษา',
                'slug' => 'cybersecurity-workshop-2026',
                'category' => 'กิจกรรม',
                'summary' => 'แผนกวิชาคอมพิวเตอร์จัดอบรมเชิงปฏิบัติการเสริมทักษะความปลอดภัยไซเบอร์และการใช้งาน Cloud ยุคใหม่',
                'content' => '<p>แผนกวิชาคอมพิวเตอร์ร่วมกับผู้เชี่ยวชาญภาคอุตสาหกรรม จัดกิจกรรมอบรมเชิงปฏิบัติการหัวข้อ Cybersecurity & Cloud Fundamentals ให้แก่นักศึกษา</p>',
                'image_url' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800&q=80',
                'views' => 76,
                'published_at' => date('Y-m-d H:i:s', strtotime('-7 days')),
                'author_name' => 'ผู้ดูแลระบบ แผนกวิชาคอมพิวเตอร์',
            ],
        ],
        default => [],
    };
}
