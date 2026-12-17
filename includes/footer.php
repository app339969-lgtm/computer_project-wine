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
<div class="cd-mascot-widget" aria-label="ผู้ช่วยน้องคอมพ์">
    <div id="cdMascotBubble" class="cd-mascot-bubble is-closed">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fw-bold small text-cd-blue"><i class="fa-solid fa-robot me-1 text-cd-yellow"></i>น้องคอมพ์ (IT Mascot)</span>
            <button type="button" id="cdMascotClose" class="btn-close" style="font-size:0.65rem;" aria-label="ปิด"></button>
        </div>
        <p id="cdMascotGreeting" class="small text-secondary mb-2">สวัสดีครับ! น้องคอมพ์ยินดีต้อนรับสู่แผนกวิชาคอมพิวเตอร์ สนใจดูเมนูไหนเลือกได้เลยครับ 👋</p>
        <div class="d-grid gap-1">
            <a href="<?= e(url('curriculum.php')) ?>" class="btn btn-cd-blue btn-sm py-1" style="font-size:0.78rem;"><i class="fa-solid fa-graduation-cap me-1"></i>หลักสูตร ปวช./ปวส.</a>
            <a href="<?= e(url('teachers.php')) ?>" class="btn btn-outline-primary btn-sm py-1" style="font-size:0.78rem;"><i class="fa-solid fa-chalkboard-user me-1"></i>ดูข้อมูลบุคลากร</a>
            <a href="<?= e(url('news.php')) ?>" class="btn btn-outline-primary btn-sm py-1" style="font-size:0.78rem;"><i class="fa-solid fa-newspaper me-1"></i>ข่าวรับสมัคร / กิจกรรม</a>
            <a href="<?= e(url('contact.php')) ?>" class="btn btn-cd-yellow btn-sm py-1" style="font-size:0.78rem;"><i class="fa-solid fa-comments me-1"></i>ติดต่อแผนก</a>
        </div>
    </div>
    <button type="button" id="cdMascotBtn" class="cd-mascot-btn position-relative" title="คุยกับน้องคอมพ์">
        <svg viewBox="0 0 90 90" width="72" height="72" xmlns="http://www.w3.org/2000/svg">
            <!-- Antenna -->
            <line x1="45" y1="10" x2="45" y2="20" stroke="#F5C542" stroke-width="3.5" stroke-linecap="round"/>
            <circle cx="45" cy="8" r="4.5" fill="#F5C542" class="cd-mascot-antenna-tip"/>
            <!-- Waving Right Arm -->
            <g class="cd-mascot-arm">
                <rect x="65" y="45" width="12" height="7" rx="3.5" fill="#F5C542"/>
                <circle cx="77" cy="48.5" r="4.5" fill="#173D70" stroke="#F5C542" stroke-width="2"/>
            </g>
            <!-- Left Arm -->
            <rect x="13" y="48" width="11" height="7" rx="3.5" fill="#F5C542"/>
            <!-- Head & Body -->
            <rect x="22" y="19" width="46" height="34" rx="12" fill="#173D70" stroke="#F5C542" stroke-width="2.5"/>
            <!-- Screen Visor -->
            <rect x="28" y="26" width="34" height="20" rx="7" fill="#0e284b"/>
            <!-- Eyes -->
            <circle cx="38" cy="35" r="3.6" fill="#F5C542" class="cd-mascot-eye"/>
            <circle cx="52" cy="35" r="3.6" fill="#F5C542" class="cd-mascot-eye"/>
            <!-- Smile -->
            <path d="M40 41 Q45 45 50 41" stroke="#38bdf8" stroke-width="2.2" fill="none" stroke-linecap="round"/>
            <!-- Torso -->
            <rect x="27" y="55" width="36" height="21" rx="8" fill="#173D70" stroke="#F5C542" stroke-width="2"/>
            <circle cx="45" cy="65" r="4.5" fill="#F5C542"/>
        </svg>
        <span class="cd-mascot-tag">น้องคอมพ์</span>
    </button>
</div>

<button id="cdBackToTop" class="cd-back-to-top" type="button" aria-label="กลับขึ้นด้านบน">
    <i class="fa-solid fa-arrow-up"></i>
</button>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('assets/js/main.js?v=8')) ?>"></script>
</body>
</html>
