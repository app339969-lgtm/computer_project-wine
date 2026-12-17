</main>
<?php
$greeterTeachers = [];
if (isset($pdo) && $pdo instanceof PDO) {
    $rows = $pdo->query('SELECT teacher_id, full_name, position, specialty, image FROM teachers ORDER BY sort_order ASC, teacher_id ASC')->fetchAll();
    $inviteTemplates = [
        'สวัสดีครับ/ค่ะ ยินดีต้อนรับสู่แผนกวิชาคอมพิวเตอร์! มาเรียนด้วยกันนะครับ/คะ 💻',
        'สนใจเทคโนโลยีและนวัตกรรมดิจิทัล มาสมัครเรียนกับพวกเราได้เลยนะครับ/คะ ✨',
        'ที่นี่เน้นลงมือปฏิบัติจริง จบแล้วมีงานทำแน่นอน มาเรียนด้วยกันนะครับ/คะ 🚀',
    ];
    foreach ($rows as $idx => $tr) {
        $nameParts = preg_split('/\s+/u', trim($tr['full_name']));
        $shortName = $nameParts[1] ?? ($nameParts[0] ?? 'อาจารย์');
        $sp = trim((string) ($tr['specialty'] ?? ''));
        $msg = $sp !== ''
            ? "สวัสดีครับ/ค่ะ {$tr['full_name']} ยินดีต้อนรับ! มาเรียนรู้ด้าน{$sp} และเทคโนโลยีคอมพิวเตอร์กับพวกเราที่วิทยาลัยเทคนิคนางรองนะครับ/คะ 🎓"
            : $inviteTemplates[$idx % count($inviteTemplates)];
        $greeterTeachers[] = [
            'id'         => (int) $tr['teacher_id'],
            'full_name'  => $tr['full_name'],
            'short_name' => $shortName,
            'position'   => $tr['position'],
            'image'      => image_src($tr['image'], 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80'),
            'greeting'   => $msg,
            'detail_url' => url('teacher_detail.php?id=' . (int) $tr['teacher_id']),
        ];
    }
}
$firstTeacher = $greeterTeachers[0] ?? null;
?>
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

<?php if ($firstTeacher): ?>
<script id="cdTeacherGreeterData" type="application/json"><?= json_encode($greeterTeachers, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<div class="cd-mascot-widget" aria-label="คณาจารย์ทักทายและชักชวนมาเรียน">
    <div id="cdMascotBubble" class="cd-mascot-bubble is-closed">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <div>
                <div id="cdGreeterName" class="fw-bold small text-cd-blue lh-sm"><?= e($firstTeacher['full_name']) ?></div>
                <div id="cdGreeterRole" class="text-muted" style="font-size:0.72rem;"><?= e($firstTeacher['position']) ?></div>
            </div>
            <button type="button" id="cdMascotClose" class="btn-close flex-shrink-0" style="font-size:0.65rem;" aria-label="ปิด"></button>
        </div>
        <p id="cdGreeterMsg" class="small text-secondary mb-2"><?= e($firstTeacher['greeting']) ?></p>
        <div class="d-flex gap-1 mb-2">
            <button type="button" id="cdMascotNext" class="btn btn-outline-secondary btn-sm py-1 flex-grow-1" style="font-size:0.75rem;">
                <i class="fa-solid fa-forward me-1"></i>อาจารย์ท่านถัดไป
            </button>
            <a id="cdGreeterDetailLink" href="<?= e($firstTeacher['detail_url']) ?>" class="btn btn-outline-primary btn-sm py-1" style="font-size:0.75rem;">ประวัติ</a>
        </div>
        <div class="d-grid gap-1">
            <a href="<?= e(url('curriculum.php')) ?>" class="btn btn-cd-blue btn-sm py-1" style="font-size:0.78rem;"><i class="fa-solid fa-graduation-cap me-1"></i>ดูหลักสูตร ปวช./ปวส.</a>
            <a href="<?= e(url('contact.php')) ?>" class="btn btn-cd-yellow btn-sm py-1" style="font-size:0.78rem;"><i class="fa-solid fa-comments me-1"></i>สนใจสมัครเรียน / ติดต่อแผนก</a>
        </div>
    </div>
    <button type="button" id="cdMascotBtn" class="cd-mascot-btn position-relative" title="คณาจารย์ทักทาย">
        <img id="cdGreeterAvatar" src="<?= e($firstTeacher['image']) ?>" alt="<?= e($firstTeacher['full_name']) ?>" class="cd-teacher-greeter-avatar">
        <span id="cdGreeterTag" class="cd-mascot-tag"><?= e($firstTeacher['short_name']) ?></span>
    </button>
</div>
<?php endif; ?>

<button id="cdBackToTop" class="cd-back-to-top" type="button" aria-label="กลับขึ้นด้านบน">
    <i class="fa-solid fa-arrow-up"></i>
</button>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('assets/js/main.js?v=9')) ?>"></script>
</body>
</html>
