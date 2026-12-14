<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'เกี่ยวกับแผนก';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="cd-page-header">
    <div class="container">
        <h1 class="fw-bold mb-1">เกี่ยวกับ<?= e(SITE_NAME) ?></h1>
        <p class="mb-0 opacity-85">ประวัติความเป็นมา วิสัยทัศน์ พันธกิจ และความพร้อมด้านห้องปฏิบัติการ</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-center mb-5">
            <div class="col-lg-6">
                <h2 class="cd-section-title mb-3">ความเป็นมาของแผนก</h2>
                <p class="text-secondary">
                    แผนกวิชาคอมพิวเตอร์ก่อตั้งขึ้นเพื่อผลิตและพัฒนากำลังคนด้านเทคโนโลยีสารสนเทศและคอมพิวเตอร์ที่มีความรู้ความสามารถทั้งภาคทฤษฎีและภาคปฏิบัติ
                    สามารถนำเทคโนโลยีสมัยใหม่ไปประยุกต์ใช้ในการพัฒนาซอฟต์แวร์ ระบบเครือข่าย และการบริหารจัดการข้อมูลในองค์กรได้อย่างมีประสิทธิภาพ
                </p>
                <p class="text-secondary mb-0">
                    เรามุ่งเน้นการเรียนรู้ผ่านโครงงานจริง (Project-Based Learning) ร่วมกับสถานประกอบการชั้นนำ เพื่อให้นักศึกษาพร้อมทำงานทันทีหลังสำเร็จการศึกษา
                </p>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?w=900&q=80"
                     alt="ห้องปฏิบัติการคอมพิวเตอร์" class="img-fluid rounded-4 shadow-sm">
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="cd-card p-4 h-100">
                    <div class="cd-icon-box mb-3"><i class="bi bi-eye-fill"></i></div>
                    <h4 class="fw-bold text-primary">วิสัยทัศน์ (Vision)</h4>
                    <p class="text-muted mb-0">
                        เป็นผู้นำในการผลิตกำลังคนด้านเทคโนโลยีดิจิทัลและนวัตกรรมซอฟต์แวร์ที่มีคุณภาพ มีคุณธรรม จริยธรรม และทักษะการเรียนรู้ตลอดชีวิต
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="cd-card p-4 h-100">
                    <div class="cd-icon-box mb-3"><i class="bi bi-bullseye"></i></div>
                    <h4 class="fw-bold text-primary">พันธกิจ (Mission)</h4>
                    <ul class="text-muted mb-0 ps-3">
                        <li>จัดการเรียนการสอนที่ทันสมัย สอดคล้องกับมาตรฐานอุตสาหกรรมไอที</li>
                        <li>ส่งเสริมให้นักศึกษาสร้างสรรค์โครงงานและนวัตกรรมคอมพิวเตอร์</li>
                        <li>พัฒนาศักยภาพคณาจารย์และห้องปฏิบัติการให้ทันต่อเทคโนโลยี</li>
                        <li>บริการวิชาการด้านไอทีแก่ชุมชนและสถานประกอบการ</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
