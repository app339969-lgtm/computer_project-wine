<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'หน้าแรก';
$pdo = getDB();

if ($pdo) {
    $latestNews = $pdo->query(
        'SELECT n.*, a.full_name AS author_name
         FROM news n
         LEFT JOIN admins a ON n.author_id = a.id
         WHERE n.is_published = 1
         ORDER BY n.published_at DESC
         LIMIT 3'
    )->fetchAll();

    $curriculums = $pdo->query(
        'SELECT c.*, t.full_name AS coordinator_name
         FROM curriculum c
         LEFT JOIN teachers t ON c.coordinator_id = t.id
         ORDER BY c.id ASC
         LIMIT 3'
    )->fetchAll();

    $teacherCount = (int) $pdo->query('SELECT COUNT(*) FROM teachers')->fetchColumn();
    $curriculumCount = (int) $pdo->query('SELECT COUNT(*) FROM curriculum')->fetchColumn();
    $newsCount = (int) $pdo->query('SELECT COUNT(*) FROM news WHERE is_published = 1')->fetchColumn();
} else {
    $latestNews = get_sample_data('news');
    $curriculums = get_sample_data('curriculum');
    $teacherCount = count(get_sample_data('teachers'));
    $curriculumCount = count($curriculums);
    $newsCount = count($latestNews);
}

require_once __DIR__ . '/includes/navbar.php';
?>

<section class="cd-hero">
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="cd-hero-pill mb-3">
                    <i class="bi bi-stars"></i> ยินดีต้อนรับสู่<?= e(SITE_NAME) ?>
                </span>
                <h1 class="display-5 fw-bold mb-3">
                    สร้างนักพัฒนาและผู้เชี่ยวชาญเทคโนโลยี<span class="text-warning">ยุคดิจิทัล</span>
                </h1>
                <p class="lead opacity-90 mb-4">
                    เรียนรู้การเขียนโปรแกรม พัฒนาเว็บแอปพลิเคชัน ระบบฐานข้อมูล เครือข่ายคอมพิวเตอร์ และความมั่นคงปลอดภัยไซเบอร์ ด้วยการลงมือปฏิบัติจริง
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="/curriculum.php" class="btn btn-cd-accent btn-lg">
                        <i class="bi bi-journal-code me-2"></i>ดูหลักสูตรการเรียน
                    </a>
                    <a href="/contact.php" class="btn btn-outline-light btn-lg rounded-3">
                        <i class="bi bi-chat-dots me-2"></i>ติดต่อสอบถาม
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-4 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-25 text-center">
                            <div class="display-6 fw-bold text-warning"><?= $curriculumCount ?></div>
                            <div class="small">หลักสูตรทันสมัย</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-25 text-center">
                            <div class="display-6 fw-bold text-warning"><?= $teacherCount ?></div>
                            <div class="small">คณาจารย์ผู้เชี่ยวชาญ</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-25 text-center">
                            <div class="display-6 fw-bold text-warning"><?= $newsCount ?>+</div>
                            <div class="small">ข่าวสารและกิจกรรม</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-25 text-center">
                            <div class="display-6 fw-bold text-warning">100%</div>
                            <div class="small">เน้นปฏิบัติจริง</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="cd-section-title mb-1">ข่าวประชาสัมพันธ์ล่าสุด</h2>
                <p class="text-muted mb-0">อัปเดตกิจกรรม ผลงานนักศึกษา และประกาศสำคัญของแผนก</p>
            </div>
            <a href="/news.php" class="btn btn-outline-primary rounded-3">ดูทั้งหมด <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4">
            <?php foreach ($latestNews as $item): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="cd-card h-100 d-flex flex-column">
                        <img src="<?= e($item['image_url'] ?: 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80') ?>"
                             alt="<?= e($item['title']) ?>" class="cd-card-img">
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge cd-badge-category"><?= e($item['category']) ?></span>
                                <small class="text-muted"><i class="bi bi-calendar3 me-1"></i><?= format_date_th($item['published_at']) ?></small>
                            </div>
                            <h5 class="fw-bold mb-2"><?= e($item['title']) ?></h5>
                            <p class="text-muted small flex-grow-1"><?= e($item['summary']) ?></p>
                            <a href="/news_detail.php?id=<?= (int) $item['id'] ?>" class="btn btn-cd-primary btn-sm align-self-start mt-2">
                                อ่านรายละเอียด <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="cd-section-title mb-1">หลักสูตรที่เปิดสอน</h2>
                <p class="text-muted mb-0">หลักสูตรมาตรฐานอาชีวศึกษาที่ตอบโจทย์อุตสาหกรรมไอที</p>
            </div>
            <a href="/curriculum.php" class="btn btn-outline-primary rounded-3">รายละเอียดหลักสูตร <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4">
            <?php foreach ($curriculums as $c): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="cd-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="cd-icon-box"><i class="bi bi-laptop"></i></span>
                            <span class="badge bg-primary-subtle text-primary fs-6"><?= e($c['level']) ?> • <?= e($c['duration']) ?></span>
                        </div>
                        <h5 class="fw-bold mb-2"><?= e($c['title']) ?></h5>
                        <p class="text-muted small mb-3"><?= e($c['description']) ?></p>
                        <div class="small text-secondary">
                            <i class="bi bi-person-badge text-primary me-1"></i>ผู้รับผิดชอบ: <?= e($c['coordinator_name'] ?? 'คณาจารย์ประจำแผนก') ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
