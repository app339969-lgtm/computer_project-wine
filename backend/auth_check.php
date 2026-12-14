<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (empty($_SESSION['admin_id'])) {
    set_flash('warning', 'กรุณาเข้าสู่ระบบผู้ดูแลเว็บไซต์ก่อนใช้งาน');
    redirect('/admin/login.php');
}
