</main>
<footer class="cd-footer pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="cd-brand-badge"><i class="bi bi-cpu-fill"></i></span>
                    <div>
                        <h5 class="mb-0 text-white fw-bold"><?= e(SITE_NAME) ?></h5>
                        <small class="text-warning"><?= e(SITE_SUBTITLE) ?></small>
                    </div>
                </div>
                <p class="small mb-0 opacity-75">
                    มุ่งมั่นพัฒนากำลังคนด้านเทคโนโลยีสารสนเทศ การเขียนโปรแกรม ระบบเครือข่าย และนวัตกรรมดิจิทัลสู่มาตรฐานวิชาชีพ
                </p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6 class="text-warning fw-bold mb-3">เมนูลัด</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="/index.php"><i class="bi bi-chevron-right me-1"></i>หน้าแรก</a></li>
                    <li><a href="/about.php"><i class="bi bi-chevron-right me-1"></i>เกี่ยวกับแผนก</a></li>
                    <li><a href="/curriculum.php"><i class="bi bi-chevron-right me-1"></i>หลักสูตรการเรียนการสอน</a></li>
                    <li><a href="/teachers.php"><i class="bi bi-chevron-right me-1"></i>ข้อมูลบุคลากร</a></li>
                    <li><a href="/news.php"><i class="bi bi-chevron-right me-1"></i>ข่าวประชาสัมพันธ์</a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6">
                <h6 class="text-warning fw-bold mb-3">ติดต่อแผนก</h6>
                <ul class="list-unstyled small d-grid gap-2 opacity-85">
                    <li><i class="bi bi-geo-alt-fill text-warning me-2"></i><?= e(DEPARTMENT_ADDRESS) ?></li>
                    <li><i class="bi bi-telephone-fill text-warning me-2"></i><?= e(DEPARTMENT_PHONE) ?></li>
                    <li><i class="bi bi-envelope-fill text-warning me-2"></i><?= e(DEPARTMENT_EMAIL) ?></li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center small opacity-75">
            <span>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</span>
            <span>Developed with PHP, MySQL &amp; Bootstrap 5</span>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/main.js"></script>
</body>
</html>
