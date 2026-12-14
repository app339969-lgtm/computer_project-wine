<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

function is_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

function current_admin(): array
{
    return [
        'admin_id'  => $_SESSION['admin_id'] ?? 0,
        'username'  => $_SESSION['admin_username'] ?? '',
        'full_name' => $_SESSION['admin_full_name'] ?? 'ผู้ดูแลระบบ',
        'role'      => $_SESSION['admin_role'] ?? 'admin',
    ];
}

function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('warning', 'กรุณาเข้าสู่ระบบผู้ดูแลก่อนใช้งาน');
        redirect('admin/login.php');
    }
}
