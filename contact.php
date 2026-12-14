<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'ติดต่อแผนก';
$flash = get_flash();
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="cd-page-header">
    <div class="container">
        <h1 class="fw-bold mb-1">ติดต่อ<?= e(SITE_NAME) ?></h1>
        <p class="mb-0 opacity-85">สอบถามข้อมูลหลักสูตร การรับสมัคร หรือติดต่อประสานงาน</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show rounded-3" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="cd-card p-4 h-100">
                    <h4 class="fw-bold text-primary mb-4">ข้อมูลการติดต่อ</h4>
                    <div class="d-grid gap-3">
                        <div class="d-flex gap-3">
                            <span class="cd-icon-box flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></span>
                            <div>
                                <div class="fw-semibold">ที่อยู่แผนก</div>
                                <div class="small text-muted"><?= e(DEPARTMENT_ADDRESS) ?></div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <span class="cd-icon-box flex-shrink-0"><i class="bi bi-telephone-fill"></i></span>
                            <div>
                                <div class="fw-semibold">โทรศัพท์</div>
                                <div class="small text-muted"><?= e(DEPARTMENT_PHONE) ?></div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <span class="cd-icon-box flex-shrink-0"><i class="bi bi-envelope-fill"></i></span>
                            <div>
                                <div class="fw-semibold">อีเมล</div>
                                <div class="small text-muted"><?= e(DEPARTMENT_EMAIL) ?></div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <span class="cd-icon-box flex-shrink-0"><i class="bi bi-clock-fill"></i></span>
                            <div>
                                <div class="fw-semibold">เวลาทำการ</div>
                                <div class="small text-muted">จันทร์ – ศุกร์ เวลา 08:30 – 16:30 น.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="cd-card p-4">
                    <h4 class="fw-bold text-primary mb-3">ส่งข้อความถึงแผนก</h4>
                    <form action="/backend/contact_submit.php" method="POST" class="needs-validation" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">ชื่อ-นามสกุล <span class="text-danger">*</span></label>
                                <input type="text" name="sender_name" class="form-control" required maxlength="120">
                                <div class="invalid-feedback">กรุณากรอกชื่อ-นามสกุล</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">อีเมล <span class="text-danger">*</span></label>
                                <input type="email" name="sender_email" class="form-control" required maxlength="120">
                                <div class="invalid-feedback">กรุณากรอกอีเมลให้ถูกต้อง</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">เบอร์โทรศัพท์</label>
                                <input type="text" name="phone" class="form-control" maxlength="30">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">หัวข้อติดต่อ <span class="text-danger">*</span></label>
                                <input type="text" name="subject" class="form-control" required maxlength="200">
                                <div class="invalid-feedback">กรุณากรอกหัวข้อติดต่อ</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">ข้อความ <span class="text-danger">*</span></label>
                                <textarea name="message" rows="5" class="form-control" required></textarea>
                                <div class="invalid-feedback">กรุณากรอกรายละเอียดข้อความ</div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-cd-accent">
                                    <i class="bi bi-send-fill me-2"></i>ส่งข้อความ
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
