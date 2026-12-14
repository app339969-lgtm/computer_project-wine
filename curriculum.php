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
    <div class="container">
        <h2 class="fw-bold mb-1">หลักสูตรการเรียนการสอน</h2>
        <p class="mb-0 small opacity-85">หลักสูตรที่เปิดสอน ระดับการศึกษา รายละเอียดวิชา ระยะเวลา และข้อมูลการรับสมัคร</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if (empty($curriculums)): ?>
            <div class="alert alert-info">ยังไม่มีข้อมูลหลักสูตรในระบบ</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($curriculums as $c): ?>
                    <div class="col-lg-6">
                        <div class="cd-card p-4 h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <h5 class="fw-bold text-cd-blue mb-0"><?= e($c['curriculum_name']) ?></h5>
                                <span class="badge bg-primary flex-shrink-0"><?= e($c['education_level']) ?> • <?= e($c['duration']) ?></span>
                            </div>
                            <p class="text-secondary small"><?= nl2br(e($c['description'])) ?></p>
                            <div class="bg-warning bg-opacity-10 rounded-3 p-3 mt-auto">
                                <div class="fw-semibold small text-dark mb-1"><i class="fa-solid fa-user-check me-1 text-cd-blue"></i>ข้อมูลการรับสมัคร / คุณสมบัติ</div>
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
