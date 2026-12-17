<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'หลักสูตร';
$pdo = getDB();
$curriculums = $pdo->query('SELECT * FROM curriculum ORDER BY curriculum_id ASC')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="cd-page-header">
    <div class="container cd-hero-animate">
        <span class="cd-hero-pill mb-2"><i class="fa-solid fa-graduation-cap"></i> หลักสูตรอาชีวศึกษา</span>
        <h2 class="fw-bold mb-1">หลักสูตรการเรียนการสอน</h2>
        <p class="mb-0 small opacity-85">หลักสูตรที่เปิดสอน ระดับการศึกษา รายละเอียดวิชา ระยะเวลา และข้อมูลการรับสมัคร</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if (empty($curriculums)): ?>
            <div class="alert alert-info">ยังไม่มีข้อมูลหลักสูตรในระบบ</div>
        <?php else: ?>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 reveal">
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="cd-filter-btn active" data-curr-filter="all">
                        <i class="fa-solid fa-layer-group me-1"></i>ทั้งหมด (<?= count($curriculums) ?>)
                    </button>
                    <button type="button" class="cd-filter-btn" data-curr-filter="ปวช.">
                        <i class="fa-solid fa-school me-1"></i>ระดับ ปวช.
                    </button>
                    <button type="button" class="cd-filter-btn" data-curr-filter="ปวส.">
                        <i class="fa-solid fa-user-graduate me-1"></i>ระดับ ปวส.
                    </button>
                </div>
                <a href="<?= e(url('contact.php')) ?>" class="btn btn-cd-yellow btn-sm">
                    <i class="fa-solid fa-comments me-1"></i>สอบถามการสมัครเรียน
                </a>
            </div>

            <div class="row g-4">
                <?php foreach ($curriculums as $c): ?>
                    <?php
                    $isHigh = str_contains($c['education_level'], 'ปวส');
                    $isBiz = str_contains($c['curriculum_name'], 'ธุรกิจ');
                    $icon = $isBiz ? 'fa-chart-line' : 'fa-laptop-code';
                    ?>
                    <div class="col-lg-6 cd-curr-item" data-level="<?= e($c['education_level']) ?>">
                        <div class="cd-card cd-curr-card <?= $isHigh ? 'cd-curr-high' : '' ?> p-4 h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="cd-icon-box flex-shrink-0"><i class="fa-solid <?= $icon ?>"></i></span>
                                    <div>
                                        <h5 class="fw-bold text-cd-blue mb-1"><?= e($c['curriculum_name']) ?></h5>
                                        <span class="badge <?= $isHigh ? 'bg-warning text-dark' : 'bg-primary' ?>">
                                            <?= e($c['education_level']) ?> • ระยะเวลา <?= e($c['duration']) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <p class="text-secondary small mb-3"><?= nl2br(e($c['description'])) ?></p>
                            <div class="bg-warning bg-opacity-10 border border-warning-subtle rounded-3 p-3 mt-auto">
                                <div class="fw-semibold small text-cd-blue mb-1"><i class="fa-solid fa-user-check me-1"></i>ข้อมูลการรับสมัคร / คุณสมบัติ</div>
                                <div class="small text-secondary"><?= nl2br(e($c['admission_info'])) ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
