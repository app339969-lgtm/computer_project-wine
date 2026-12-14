# เว็บไซต์ประชาสัมพันธ์แผนกวิชาคอมพิวเตอร์ (PHP 8+ & MySQL PDO)

เว็บไซต์ประชาสัมพันธ์แผนกวิชาคอมพิวเตอร์ พัฒนาด้วย **HTML5, CSS3, JavaScript, Bootstrap 5, PHP 8+, MySQL (PDO), Font Awesome และ Google Fonts** ในโทนสีน้ำเงิน (`#173D70`) และเหลือง (`#F5C542`)

## วิธีติดตั้งและใช้งานบน XAMPP
1. เปิด **XAMPP Control Panel** แล้วกด Start **Apache** และ **MySQL**
2. เข้า `http://localhost/phpmyadmin`
3. นำเข้าไฟล์ `database/computer_department.sql` (ระบบจะสร้างฐานข้อมูล `computer_department` และตารางทั้ง 11 ตารางให้อัตโนมัติ)
4. ตรวจสอบการตั้งค่าฐานข้อมูลใน `config/database.php` (ค่าเริ่มต้น: `127.0.0.1`, `root`, รหัสผ่านว่าง, `computer_department`)
5. เปิดเว็บไซต์ที่:
   - **หน้าเว็บผู้เข้าชม**: `http://localhost/computer-department/`
   - **ระบบผู้ดูแล (Admin)**: `http://localhost/computer-department/admin/login.php`
   - **บัญชีเริ่มต้น**: Username `admin` / Password `password`
