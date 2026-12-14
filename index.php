<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'หน้าแรก';
$pdo = getDB();

$banners = $pdo->query("SELECT * FROM banners WHERE status = 'active' ORDER BY sort_order ASC, banner_id ASC")->fetchAll();
$dept = $pdo->query('SELECT * FROM department_info LIMIT 1')->fetch() ?: [];
$latestNews = $pdo->query(
    "SELECT n.*, c.category_name, a.full_name AS author_name
     FROM news n
     LEFT JOIN categories c ON n.category_id = c.category_id
     LEFT JOIN admins a ON n.author_id = a.admin_id
     WHERE n.status = 'published'
     ORDER BY n.published_at DESC
     LIMIT 3"
)->fetchAll();
$galleries = $pdo->query('SELECT * FROM gallery ORDER BY event_date DESC, gallery_id DESC LIMIT 2')->fetchAll();

$stats = [
    'news'       => (int) $pdo->query("SELECT COUNT(*) FROM news WHERE status = 'published'")->fetchColumn(),
    'teachers'   => (int) $pdo->query('SELECT COUNT(*) FROM teachers')->fetchColumn(),
    'curriculum' => (int) $pdo->query('SELECT COUNT(*) FROM curriculum')->fetchColumn(),
    'gallery'    => (int) $pdo->query('SELECT COUNT(*) FROM gallery')->fetchColumn(),
];

require_once __DIR__ . '/includes/header.php';
?>

<section id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <?php if (empty($banners)): ?>
            <div class="carousel-item active">
                <div class="cd-hero" style="background: linear-gradient(105deg, #0e284b 0%, #173D70 100%);">
                    <div class="container">
                        <div class="col-lg-7">
                            <span class="cd-hero-pill mb-3"><i class="fa-solid fa-star"></i> <?= e($dept['department_name'] ?? SITE_NAME) ?></span>
                            <h1 class="display-6 fw-bold mb-3">ยินดีต้อนรับสู่<?= e($dept['department_name'] ?? SITE_NAME) ?></h1>
                            <p class="fs-6 opacity-90 mb-4"><?= e($dept['philosophy'] ?? '') ?></p>
                            <a href="<?= e(url('curriculum.php')) ?>" class="btn btn-cd-yellow">ดูหลักสูตร</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($banners as $idx => $b): ?>
                <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                    <div class="cd-hero" style="background: linear-gradient(105deg, rgba(14,40,75,0.92) 0%, rgba(23,61,112,0.78) 65%, rgba(23,61,112,0.65) 100%), url('<?= e(image_src($b['image'])) ?>') center/cover no-repeat;">
                        <div class="container">
                            <div class="col-lg-7">
                                <span class="cd-hero-pill mb-3"><i class="fa-solid fa-star"></i> <?= e($dept['department_name'] ?? SITE_NAME) ?></span>
                                <h1 class="display-6 fw-bold mb-3"><?= e($b['title']) ?></h1>
                                <p class="fs-6 opacity-90 mb-4"><?= e($dept['philosophy'] ?? '') ?></p>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="<?= e($b['link'] ? image_src($b['link']) : url('curriculum.php')) ?>" class="btn btn-cd-yellow">
                                        <i class="fa-solid fa-book-open me-2"></i>ดูรายละเอียด
                                    </a>
                                    <a href="<?= e(url('contact.php')) ?>" class="btn btn-outline-light rounded-3">
                                        <i class="fa-solid fa-comments me-2"></i>ติดต่อเรา
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <?php if (count($banners) > 1): ?>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
    <?php endif; ?>
</section>

<section class="cd-stats-float">
    <div class="container">
        <div class="cd-stats-box py-3 px-4">
            <div class="row g-3 text-center align-items-center">
                <div class="col-6 col-md-3"><div class="fs-3 fw-bold text-cd-blue lh-1"><?= $stats['news'] ?></div><div class="small text-muted mt-1">ข่าวประชาสัมพันธ์</div></div>
                <div class="col-6 col-md-3"><div class="fs-3 fw-bold text-cd-blue lh-1"><?= $stats['teachers'] ?></div><div class="small text-muted mt-1">บุคลากรและครู</div></div>
                <div class="col-6 col-md-3"><div class="fs-3 fw-bold text-cd-blue lh-1"><?= $stats['curriculum'] ?></div><div class="small text-muted mt-1">หลักสูตรเปิดสอน</div></div>
                <div class="col-6 col-md-3"><div class="fs-3 fw-bold text-cd-blue lh-1"><?= $stats['gallery'] ?></div><div class="small text-muted mt-1">อัลบั้มกิจกรรม</div></div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="cd-card p-4 bg-white mb-5">
            <div class="row align-items-center g-3">
                <div class="col-lg-9">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="cd-icon-box flex-shrink-0"><i class="fa-solid fa-graduation-cap"></i></span>
                        <div>
                            <h4 class="fw-bold text-cd-blue mb-0">แนะนำ<?= e($dept['department_name'] ?? SITE_NAME) ?></h4>
                            <small class="text-muted"><?= e($dept['philosophy'] ?? '') ?></small>
                        </div>
                    </div>
                    <p class="text-secondary small mb-0"><?= e($dept['history'] ?? '') ?></p>
                </div>
                <div class="col-lg-3 text-lg-end">
                    <a href="<?= e(url('about.php')) ?>" class="btn btn-cd-blue btn-sm">เกี่ยวกับแผนก <i class="fa-solid fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-end mb-4">
            <div><h2 class="cd-section-title mb-1">ข่าวประชาสัมพันธ์ล่าสุด</h2><p class="text-muted small mb-0">ข่าวประกาศ ข่าวกิจกรรม และข่าวสารจากแผนก</p></div>
            <a href="<?= e(url('news.php')) ?>" class="btn btn-outline-primary btn-sm rounded-3">ดูทั้งหมด <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4 mb-5">
            <?php foreach ($latestNews as $item): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="cd-card h-100 d-flex flex-column">
                        <img src="<?= e(image_src($item['image'], 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80')) ?>"
                             alt="<?= e($item['title']) ?>" class="cd-card-img">
                        <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge cd-badge-category"><?= e($item['category_name'] ?? 'ทั่วไป') ?></span>
                                <small class="text-muted" style="font-size:0.78rem;"><i class="fa-regular fa-calendar me-1"></i><?= format_date_th($item['published_at']) ?></small>
                            </div>
                            <h6 class="fw-bold mb-2 line-clamp-2"><?= e($item['title']) ?></h6>
                            <p class="text-muted small flex-grow-1 line-clamp-3 mb-3"><?= e(strip_tags($item['content'])) ?></p>
                            <a href="<?= e(url('news_detail.php?id=' . (int) $item['news_id'])) ?>" class="btn btn-cd-blue btn-sm align-self-start">อ่านรายละเอียด</a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="d-flex justify-content-between align-items-end mb-4">
            <div><h2 class="cd-section-title mb-1">กิจกรรมล่าสุด</h2><p class="text-muted small mb-0">ภาพบรรยากาศและโครงการนักศึกษา</p></div>
            <a href="<?= e(url('gallery.php')) ?>" class="btn btn-outline-primary btn-sm rounded-3">ดูอัลบั้มทั้งหมด <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4">
            <?php foreach ($galleries as $g): ?>
                <div class="col-md-6">
                    <a href="<?= e(url('gallery_detail.php?id=' . (int) $g['gallery_id'])) ?>" class="text-decoration-none text-dark">
                        <div class="cd-card h-100 d-flex flex-column">
                            <img src="<?= e(image_src($g['cover_image'], 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=800&q=80')) ?>"
                                 alt="<?= e($g['title']) ?>" class="cd-card-img">
                            <div class="p-3 p-lg-4">
                                <small class="text-cd-blue fw-semibold"><i class="fa-regular fa-calendar-check me-1"></i><?= format_date_th($g['event_date']) ?></small>
                                <h6 class="fw-bold mt-1 mb-1"><?= e($g['title']) ?></h6>
                                <p class="text-muted small line-clamp-2 mb-0"><?= e($g['description']) ?></p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
