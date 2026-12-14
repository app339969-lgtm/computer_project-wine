<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'คำถามที่พบบ่อย (FAQ)';
$pdo = getDB();
$faqs = $pdo->query('SELECT * FROM faqs ORDER BY sort_order ASC, faq_id ASC')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="cd-page-header">
    <div class="container">
        <h2 class="fw-bold mb-1">คำถามที่พบบ่อย (FAQ)</h2>
        <p class="mb-0 small opacity-85">คำถามเกี่ยวกับการสมัครเรียน หลักสูตร และการเรียนการสอน</p>
    </div>
</section>

<section class="py-5">
    <div class="container" style="max-width: 860px;">
        <?php if (empty($faqs)): ?>
            <div class="alert alert-info">ยังไม่มีข้อมูลคำถามที่พบบ่อย</div>
        <?php else: ?>
            <div class="accordion" id="faqAccordion">
                <?php foreach ($faqs as $idx => $f): ?>
                    <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $idx === 0 ? '' : 'collapsed' ?> fw-semibold" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq<?= (int) $f['faq_id'] ?>">
                                <?= e($f['question']) ?>
                            </button>
                        </h2>
                        <div id="faq<?= (int) $f['faq_id'] ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>"
                             data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-secondary small">
                                <?= nl2br(e($f['answer'])) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
