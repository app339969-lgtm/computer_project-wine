</main>
<?php
$greeterTeachers = [];
if (isset($pdo) && $pdo instanceof PDO) {
    $rows = $pdo->query('SELECT teacher_id, full_name, position, specialty, image FROM teachers ORDER BY sort_order ASC, teacher_id ASC')->fetchAll();
    foreach ($rows as $idx => $tr) {
        $rawName = trim($tr['full_name']);
        $isFemale = (bool) preg_match('/^(นางสาว|นาง|น\.ส\.)/u', $rawName);
        $hi = $isFemale ? 'ค่ะ' : 'ครับ';
        $end = $isFemale ? 'นะคะ' : 'นะครับ';

        $cleanName = preg_replace('/^(นางสาว|นาย|นาง|อ\.ดร\.|อ\.|ดร\.|อาจารย์|ครู)\s*/u', '', $rawName);
        $nameParts = preg_split('/\s+/u', trim((string) $cleanName));
        $firstName = $nameParts[0] ?? 'ครู';
        $teacherCall = 'ครู' . $firstName;
        $sp = trim((string) ($tr['specialty'] ?? ''));

        $fallbackMsgs = [
            "สวัสดี{$hi} {$teacherCall} ยินดีต้อนรับสู่แผนกวิชาคอมพิวเตอร์! มาเรียนด้วยกัน{$end} 💻",
            "สวัสดี{$hi} สนใจเทคโนโลยีและนวัตกรรมดิจิทัล มาสมัครเรียนกับพวกเราได้เลย{$end} ✨",
            "สวัสดี{$hi} ที่นี่เน้นลงมือปฏิบัติจริง จบแล้วมีงานทำแน่นอน มาเรียนด้วยกัน{$end} 🚀",
        ];
        $msg = $sp !== ''
            ? "สวัสดี{$hi} {$teacherCall} ยินดีต้อนรับ! มาเรียนรู้ด้าน{$sp} และเทคโนโลยีคอมพิวเตอร์กับพวกเราที่วิทยาลัยเทคนิคนางรอง{$end} 🎓"
            : $fallbackMsgs[$idx % count($fallbackMsgs)];
        $greeterTeachers[] = [
            'id'         => (int) $tr['teacher_id'],
            'full_name'  => 'ครู ' . trim((string) $cleanName),
            'short_name' => $teacherCall,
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
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small">
            <span class="opacity-75">&copy; <?= date('Y') ?> <?= e($deptHeader['department_name'] ?? SITE_NAME) ?>. All rights reserved.</span>
            <a href="<?= e(url('admin/login.php')) ?>" class="cd-footer-admin-btn" title="เข้าสู่ระบบผู้ดูแล">
                <i class="fa-solid fa-shield-halved me-1"></i>Admin
            </a>
        </div>
    </div>
</footer>

<?php if ($firstTeacher): ?>
<script id="cdTeacherGreeterData" type="application/json"><?= json_encode($greeterTeachers, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<div class="cd-mascot-widget" aria-label="คุณครูทักทายและชักชวนมาเรียน">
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
                <i class="fa-solid fa-forward me-1"></i>ครูท่านถัดไป
            </button>
            <a id="cdGreeterDetailLink" href="<?= e($firstTeacher['detail_url']) ?>" class="btn btn-outline-primary btn-sm py-1" style="font-size:0.75rem;">ประวัติ</a>
        </div>
        <div class="d-grid gap-1">
            <a href="<?= e(url('curriculum.php')) ?>" class="btn btn-cd-blue btn-sm py-1" style="font-size:0.78rem;"><i class="fa-solid fa-graduation-cap me-1"></i>ดูหลักสูตร ปวช./ปวส.</a>
            <a href="<?= e(url('contact.php')) ?>" class="btn btn-cd-yellow btn-sm py-1" style="font-size:0.78rem;"><i class="fa-solid fa-comments me-1"></i>สนใจสมัครเรียน / ติดต่อแผนก</a>
        </div>
    </div>
    <button type="button" id="cdMascotBtn" class="cd-mascot-btn position-relative" title="คุณครูทักทาย">
        <svg viewBox="0 0 92 132" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
            <defs>
                <clipPath id="cdTeacherFaceClip">
                    <circle cx="46" cy="30" r="24"/>
                </clipPath>
            </defs>
            <!-- Ground Shadow -->
            <ellipse class="cd-mascot-shadow" cx="46" cy="126" rx="22" ry="4" fill="rgba(14,40,75,0.22)"/>
            <!-- Independent Legs & Shoes -->
            <g class="cd-mascot-leg-l">
                <rect x="34" y="96" width="9" height="24" rx="4" fill="#0e284b"/>
                <ellipse cx="38" cy="121" rx="7" ry="3.5" fill="#1e293b"/>
            </g>
            <g class="cd-mascot-leg-r">
                <rect x="49" y="96" width="9" height="24" rx="4" fill="#0e284b"/>
                <ellipse cx="54" cy="121" rx="7" ry="3.5" fill="#1e293b"/>
            </g>
            <g class="cd-mascot-torso">
                <!-- Left Arm holding Tablet -->
                <g class="cd-mascot-left-arm">
                    <path d="M30 64 Q18 74 22 86" stroke="#173D70" stroke-width="9" stroke-linecap="round" fill="none"/>
                    <rect x="13" y="74" width="16" height="20" rx="3" fill="#38bdf8" stroke="#F5C542" stroke-width="2"/>
                </g>
                <!-- Suit Torso -->
                <rect x="28" y="57" width="36" height="42" rx="12" fill="#173D70" stroke="#F5C542" stroke-width="2"/>
                <!-- White Shirt & Gold Tie -->
                <polygon points="40,57 52,57 46,74" fill="#ffffff"/>
                <polygon points="44,61 48,61 49,78 46,83 43,78" fill="#F5C542"/>
                <!-- Waving Right Arm -->
                <g class="cd-mascot-arm">
                    <path d="M62 66 Q76 54 80 40" stroke="#173D70" stroke-width="9" stroke-linecap="round" fill="none"/>
                    <circle cx="80" cy="39" r="5" fill="#fde68a" stroke="#F5C542" stroke-width="1.5"/>
                </g>
            </g>
            <!-- Real Teacher Face Head (zoomed to face/head only) -->
            <g class="cd-mascot-head">
                <circle cx="46" cy="30" r="25.5" fill="#ffffff" stroke="#F5C542" stroke-width="3"/>
                <image id="cdGreeterSvgImg" class="cd-teacher-svg-img" x="8" y="-2" width="76" height="76"
                       href="<?= e($firstTeacher['image']) ?>" xlink:href="<?= e($firstTeacher['image']) ?>"
                       preserveAspectRatio="xMidYMin slice" clip-path="url(#cdTeacherFaceClip)"/>
                <!-- Startled Sweat Drops -->
                <g class="cd-mascot-sweat">
                    <path d="M74 16 C77 20, 77 24, 74 25 C71 24, 71 20, 74 16 Z" fill="#38bdf8" stroke="#ffffff" stroke-width="1"/>
                    <path d="M79 25 C81 28, 81 31, 79 32 C77 31, 77 28, 79 25 Z" fill="#38bdf8" stroke="#ffffff" stroke-width="0.8"/>
                </g>
            </g>
        </svg>
        <span class="cd-mascot-shock">! ว้าย!</span>
        <span id="cdGreeterTag" class="cd-mascot-tag"><?= e($firstTeacher['short_name']) ?></span>
    </button>
</div>
<?php endif; ?>

<button id="cdBackToTop" class="cd-back-to-top" type="button" aria-label="กลับขึ้นด้านบน">
    <i class="fa-solid fa-arrow-up"></i>
</button>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('assets/js/main.js?v=12')) ?>"></script>
</body>
</html>
