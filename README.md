# เว็บไซต์ประชาสัมพันธ์แผนกวิชาคอมพิวเตอร์ (Computer Department Website)

เว็บไซต์ประชาสัมพันธ์แผนกวิชาคอมพิวเตอร์ พัฒนาด้วย **PHP 8 (PDO + Prepared Statements), MySQL, HTML5, CSS3, JavaScript และ Bootstrap 5** ในโทนสีน้ำเงิน–เหลือง พร้อมระบบจัดการข้อมูลหลังบ้าน (Admin Dashboard) และรองรับการ Deploy บน **Vercel**

## โครงสร้างโปรเจกต์
- **Frontend**: `index.php`, `about.php`, `curriculum.php`, `teachers.php`, `news.php`, `news_detail.php`, `contact.php`
- **Admin Panel**: `admin/login.php`, `admin/index.php`, `admin/news.php`, `admin/teachers.php`, `admin/curriculum.php`, `admin/contacts.php`
- **Backend Handlers**: `backend/auth_check.php`, `backend/contact_submit.php`, `backend/news_handler.php`, `backend/teacher_handler.php`, `backend/curriculum_handler.php`
- **Config & Helpers**: `config/config.php`, `config/database.php`, `includes/functions.php`, `includes/navbar.php`, `includes/footer.php`
- **Database**: `database/schema.sql`

## การติดตั้งฐานข้อมูล (MySQL)
1. นำเข้าไฟล์ `database/schema.sql` ไปยัง MySQL Server (Local XAMPP/Laragon หรือ Cloud MySQL เช่น TiDB Cloud / Aiven / Railway)
2. บัญชี Admin เริ่มต้น (Seed Data):
   - **Username**: `admin`
   - **Password**: `password`
   > แนะนำให้เปลี่ยนรหัสผ่านหรืออัปเดต hash ในตาราง `admins` เมื่อนำไปใช้งานจริง

## การใช้งานแบบ Local (XAMPP / Laragon / PHP Built-in)
1. คัดลอก `.env.example` เป็น `.env` แล้วกรอกข้อมูลเชื่อมต่อ MySQL
2. รันเซิร์ฟเวอร์ PHP ชี้มาที่โฟลเดอร์โปรเจกต์

## การ Deploy ขึ้น Vercel
1. เข้าไปที่ [Vercel Dashboard](https://vercel.com/new) และ Import GitHub repository `app339969-lgtm/computer_project-wine`
2. ในหน้า **Environment Variables** ให้เพิ่มตัวแปรต่อไปนี้:
   - `DB_HOST`
   - `DB_PORT` (เช่น `3306` หรือ `4000` สำหรับ TiDB)
   - `DB_NAME` (`computer_department`)
   - `DB_USER`
   - `DB_PASS`
3. กด **Deploy** (ไฟล์ `vercel.json` ตั้งค่า `vercel-php` runtime ไว้ให้เรียบร้อยแล้ว)
   - *หมายเหตุ*: หากยังไม่ได้เชื่อมต่อ MySQL เว็บไซต์จะแสดงผลใน **Demo Mode** ด้วยข้อมูลตัวอย่างโดยไม่เกิด Error
   - บน Vercel แนะนำให้ระบุ **URL รูปภาพ** ในหน้า Admin เนื่องจากระบบไฟล์ของ Serverless เป็นแบบ Ephemeral
