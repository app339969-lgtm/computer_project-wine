<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'หลักสูตรการเรียนการสอน';
$pdo = getDB();

if ($pdo) {
    $curriculums = $pdo->query(
        'SELECT c.*, t.full_name AS coordinator_name
         FROM curriculum c
         LEFT JOIN teachers t ON c.coordinator_id = t.id
         ORDER BY c.level ASC, c.id ASC'
    )->fetchAll();
} else {
    $curriculums = get_sample_data('curriculum');
}

require_once __DIR__ . '/includes/navbar.php';
?>

<section class="cd-page-header">
    <div class="container">
        <h1 class="fw-bold mb-1">หลักสูตรการเรียนการสอน</h1>
        <p class="mb-0 opacity-85">สาขาวิชาและรายวิชาที่เปิดสอนใน<?= e(SITE_NAME) ?></p>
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
                        <div class="cd-card p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <span class="badge bg-warning text-dark fw-semibold mb-2"><?= e($c['code']) ?></span>
                                    <h4 class="fw-bold mb-0"><?= e($c['title']) ?></h4>
                                </div>
                                <span class="badge bg-primary fs-6"><?= e($c['level']) ?> • <?= e($c['duration']) ?></span>
                            </div>
                            <p class="text-secondary"><?= e($c['description']) ?></p>
                            <div class="bg-light rounded-3 p-3 mb-3">
                                <div class="fw-semibold small text-primary mb-1"><i class="bi bi-book me-1"></i>กลุ่มวิชาสำคัญ:</div>
                                <div class="small text-muted"><?= e($c['subjects_summary']) ?></div>
                            </div>
                            <div class="small text-muted">
                                <i class="bi bi-person-check-fill text-primary me-1"></i>
                                อาจารย์ผู้รับผิดชอบหลักสูตร: <strong><?= e($c['coordinator_name'] ?? 'คณาจารย์ประจำแผนก') ?></strong>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
