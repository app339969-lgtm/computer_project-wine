</main>
<footer class="cd-footer pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="cd-brand-logo-wrap">
                        <img src="<?= e(url(($deptHeader['logo'] ?: 'assets/images/logo.png') . '?v=2')) ?>" alt="<?= e($deptHeader['department_name'] ?? SITE_NAME) ?>" class="cd-brand-logo">
                    </span>
                    <div>
                        <h6 class="mb-0 text-white fw-bold"><?= e($deptHeader['department_name'] ?? SITE_NAME) ?></h6>
                        <small class="text-cd-yellow"><?= e(SITE_SUBTITLE) ?></small>
                    </div>
                </div>
                <p class="small mb-0 opacity-75">
                    มุ่งมั่นพัฒนากำลังคนด้านเทคโนโลยีสารสนเทศ การเขียนโปรแกรม ระบบเครือข่าย และนวัตกรรมดิจิทัลสู่มาตรฐานวิชาชีพ
                </p>
            </div>
            <div class="col-lg-4 col-md-6">
                <h6 class="text-cd-yellow fw-bold mb-3 small text-uppercase">เมนูลัด</h6>
                <div class="row small">
                    <div class="col-6 d-grid gap-2">
                        <a href="<?= e(url('index.php')) ?>">หน้าแรก</a>
                        <a href="<?= e(url('about.php')) ?>">เกี่ยวกับแผนก</a>
                        <a href="<?= e(url('curriculum.php')) ?>">หลักสูตร</a>
                        <a href="<?= e(url('teachers.php')) ?>">บุคลากร</a>
                    </div>
                    <div class="col-6 d-grid gap-2">
                        <a href="<?= e(url('news.php')) ?>">ข่าวประชาสัมพันธ์</a>
                        <a href="<?= e(url('gallery.php')) ?>">กิจกรรมและภาพถ่าย</a>
                        <a href="<?= e(url('faq.php')) ?>">คำถามที่พบบ่อย</a>
                        <a href="<?= e(url('contact.php')) ?>">ติดต่อเรา</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <h6 class="text-cd-yellow fw-bold mb-3 small text-uppercase">ติดต่อแผนก</h6>
                <ul class="list-unstyled small d-grid gap-2 opacity-85 mb-0">
                    <li><i class="fa-solid fa-location-dot text-cd-yellow me-2"></i><?= e($contactHeader['address']) ?></li>
                    <li><i class="fa-solid fa-phone text-cd-yellow me-2"></i><?= e($contactHeader['phone']) ?></li>
                    <li><i class="fa-solid fa-envelope text-cd-yellow me-2"></i><?= e($contactHeader['email']) ?></li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-4 opacity-25">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center small opacity-75">
            <span>&copy; <?= date('Y') ?> <?= e($deptHeader['department_name'] ?? SITE_NAME) ?>. All rights reserved.</span>
            <span>Developed with PHP 8+, MySQL (PDO) &amp; Bootstrap 5</span>
        </div>
    </div>
</footer>
<button id="cdBackToTop" class="cd-back-to-top" type="button" aria-label="กลับขึ้นด้านบน">
    <i class="fa-solid fa-arrow-up"></i>
</button>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('assets/js/main.js?v=6')) ?>"></script>
</body>
</html>
