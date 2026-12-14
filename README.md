# เว็บไซต์ประชาสัมพันธ์แผนกวิชาคอมพิวเตอร์ (Computer Department Website)

เว็บไซต์ประชาสัมพันธ์แผนกวิชาคอมพิวเตอร์ พัฒนาด้วย **Node.js (Express), MySQL (`mysql2`), HTML5, CSS3, JavaScript และ Bootstrap 5** ในโทนสีน้ำเงิน–เหลือง พร้อมระบบ Admin Dashboard และรองรับการ Deploy บน **Vercel** โดยตรง

## โครงสร้างโปรเจกต์
- `api/index.js` — Express Server & Routes (Vercel Serverless Entry Point)
- `src/db.js` — เชื่อมต่อ MySQL ด้วย `mysql2/promise` + Demo Store fallback
- `src/security.js` — ป้องกัน XSS, Signed Cookie Session และ bcrypt password verification
- `src/views.js` — เทมเพลตหน้าเว็บสาธารณะ 7 หน้า และ Admin Dashboard
- `public/assets/` — ไฟล์ CSS และ JavaScript โทนสีน้ำเงิน–เหลือง
- `database/schema.sql` — สคริปต์สร้างตาราง MySQL 5 ตาราง + PK/FK + ข้อมูลตัวอย่าง

## การเชื่อมต่อฐานข้อมูล MySQL บน Vercel
1. Import ไฟล์ `database/schema.sql` เข้า Cloud MySQL (เช่น TiDB Cloud / Aiven / Railway)
2. ตั้งค่า Environment Variables ใน Vercel Dashboard:
   - `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`
3. บัญชี Admin เริ่มต้น:
   - **URL**: `/admin/login`
   - **Username**: `admin`
   - **Password**: `password`
