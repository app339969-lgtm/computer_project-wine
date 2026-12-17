<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'ติดต่อเรา';
$pdo = getDB();
$contact = $pdo->query('SELECT * FROM contacts LIMIT 1')->fetch() ?: [];

require_once __DIR__ . '/includes/header.php';
?>

<section class="cd-page-header">
    <div class="container">
        <h2 class="fw-bold mb-1">ติดต่อแผนกวิชาคอมพิวเตอร์</h2>
        <p class="mb-0 small opacity-85">ที่อยู่ เบอร์โทรศัพท์ อีเมล ช่องทางติดต่อ และแผนที่ตั้ง</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="cd-card p-4 h-100">
                    <h5 class="fw-bold text-cd-blue mb-4">ข้อมูลการติดต่อ</h5>
                    <div class="d-grid gap-3">
                        <div class="d-flex gap-3">
                            <span class="cd-icon-box flex-shrink-0"><i class="fa-solid fa-location-dot"></i></span>
                            <div><div class="fw-semibold small">ที่อยู่แผนก</div><div class="small text-muted"><?= e($contact['address'] ?? '-') ?></div></div>
                        </div>
                        <div class="d-flex gap-3">
                            <span class="cd-icon-box flex-shrink-0"><i class="fa-solid fa-phone"></i></span>
                            <div><div class="fw-semibold small">เบอร์โทรศัพท์</div><div class="small text-muted"><?= e($contact['phone'] ?? '-') ?></div></div>
                        </div>
                        <div class="d-flex gap-3">
                            <span class="cd-icon-box flex-shrink-0"><i class="fa-solid fa-envelope"></i></span>
                            <div><div class="fw-semibold small">อีเมล</div><div class="small text-muted"><?= e($contact['email'] ?? '-') ?></div></div>
                        </div>
                        <?php if (!empty($contact['facebook'])): ?>
                            <div class="d-flex gap-3">
                                <span class="cd-icon-box flex-shrink-0"><i class="fa-brands fa-facebook-f"></i></span>
                                <div class="min-w-0">
                                    <div class="fw-semibold small">Facebook</div>
                                    <div class="small"><a href="<?= e($contact['facebook']) ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-medium text-nowrap">แผนกวิชาคอมพิวเตอร์ วิทยาลัยเทคนิคนางรอง</a></div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($contact['line'])): ?>
                            <div class="d-flex gap-3">
                                <span class="cd-icon-box flex-shrink-0"><i class="fa-brands fa-line"></i></span>
                                <div><div class="fw-semibold small">LINE</div><div class="small text-muted"><?= e($contact['line']) ?></div></div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="cd-card p-3 h-100">
                    <h6 class="fw-bold text-cd-blue mb-3 px-2"><i class="fa-solid fa-map-location-dot me-2"></i>แผนที่ตั้งแผนก</h6>
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
                        <iframe src="<?= e($contact['map_url'] ?? 'https://www.google.com/maps?q=Bangkok&output=embed') ?>"
                                style="border:0;" allowfullscreen loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
