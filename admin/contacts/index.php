<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_login();

$pdo = getDB();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
    $section = $_POST['section'] ?? 'contact';
    if ($section === 'contact') {
        $stmt = $pdo->prepare(
            'UPDATE contacts SET address=:addr, phone=:ph, email=:em, facebook=:fb, line=:ln, map_url=:mp WHERE contact_id=1'
        );
        $stmt->execute([
            ':addr' => trim($_POST['address'] ?? ''),
            ':ph'   => trim($_POST['phone'] ?? ''),
            ':em'   => trim($_POST['email'] ?? ''),
            ':fb'   => trim($_POST['facebook'] ?? ''),
            ':ln'   => trim($_POST['line'] ?? ''),
            ':mp'   => trim($_POST['map_url'] ?? ''),
        ]);
        set_flash('success', 'บันทึกข้อมูลติดต่อเรียบร้อยแล้ว');
    } elseif ($section === 'department') {
        $stmt = $pdo->prepare(
            'UPDATE department_info SET department_name=:dn, history=:his, vision=:vis, mission=:mis, philosophy=:phi WHERE department_id=1'
        );
        $stmt->execute([
            ':dn'  => trim($_POST['department_name'] ?? ''),
            ':his' => trim($_POST['history'] ?? ''),
            ':vis' => trim($_POST['vision'] ?? ''),
            ':mis' => trim($_POST['mission'] ?? ''),
            ':phi' => trim($_POST['philosophy'] ?? ''),
        ]);
        set_flash('success', 'บันทึกข้อมูลแผนกเรียบร้อยแล้ว');
    }
    redirect('admin/contacts/index.php');
}

$contact = $pdo->query('SELECT * FROM contacts LIMIT 1')->fetch() ?: [];
$dept = $pdo->query('SELECT * FROM department_info LIMIT 1')->fetch() ?: [];

$adminTitle = 'จัดการข้อมูลติดต่อและข้อมูลแผนก';
$adminActive = 'contacts';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="cd-card p-4 h-100">
            <h6 class="fw-bold text-cd-blue mb-3">ข้อมูลติดต่อและแผนที่</h6>
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="section" value="contact">
                <div class="mb-2"><label class="form-label small fw-semibold">ที่อยู่ *</label><textarea name="address" rows="2" class="form-control" required><?= e($contact['address'] ?? '') ?></textarea></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">เบอร์โทร *</label><input type="text" name="phone" class="form-control" required value="<?= e($contact['phone'] ?? '') ?>"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">อีเมล *</label><input type="email" name="email" class="form-control" required value="<?= e($contact['email'] ?? '') ?>"></div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Facebook</label><input type="text" name="facebook" class="form-control" value="<?= e($contact['facebook'] ?? '') ?>"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">LINE</label><input type="text" name="line" class="form-control" value="<?= e($contact['line'] ?? '') ?>"></div>
                </div>
                <div class="mb-3"><label class="form-label small fw-semibold">URL แผนที่ (Google Maps Embed)</label><input type="url" name="map_url" class="form-control" value="<?= e($contact['map_url'] ?? '') ?>"></div>
                <button type="submit" class="btn btn-cd-blue btn-sm">บันทึกข้อมูลติดต่อ</button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="cd-card p-4 h-100">
            <h6 class="fw-bold text-cd-blue mb-3">ข้อมูลแผนก (หน้าเกี่ยวกับแผนก)</h6>
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="section" value="department">
                <div class="mb-2"><label class="form-label small fw-semibold">ชื่อแผนก *</label><input type="text" name="department_name" class="form-control" required value="<?= e($dept['department_name'] ?? '') ?>"></div>
                <div class="mb-2"><label class="form-label small fw-semibold">ประวัติแผนก</label><textarea name="history" rows="3" class="form-control"><?= e($dept['history'] ?? '') ?></textarea></div>
                <div class="mb-2"><label class="form-label small fw-semibold">วิสัยทัศน์</label><textarea name="vision" rows="2" class="form-control"><?= e($dept['vision'] ?? '') ?></textarea></div>
                <div class="mb-2"><label class="form-label small fw-semibold">พันธกิจ</label><textarea name="mission" rows="3" class="form-control"><?= e($dept['mission'] ?? '') ?></textarea></div>
                <div class="mb-3"><label class="form-label small fw-semibold">ปรัชญา</label><input type="text" name="philosophy" class="form-control" value="<?= e($dept['philosophy'] ?? '') ?>"></div>
                <button type="submit" class="btn btn-cd-yellow btn-sm">บันทึกข้อมูลแผนก</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
