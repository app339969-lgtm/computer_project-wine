# เว็บไซต์ประชาสัมพันธ์แผนกวิชาคอมพิวเตอร์ (Computer Department Website)

เว็บไซต์ประชาสัมพันธ์แผนกวิชาคอมพิวเตอร์ พัฒนาด้วย **Node.js (Express), MySQL (`mysql2`), HTML5, CSS3, JavaScript และ Bootstrap 5** ในโทนสีน้ำเงิน–เหลือง พร้อมระบบ Admin Dashboard และรองรับการ Deploy บน **Vercel** โดยตรง

## ขั้นตอนเชื่อมต่อฐานข้อมูล MySQL จริง (TiDB Cloud ฟรี + Vercel)
ระบบมี **Auto-Migrate** ในตัว (สร้างตารางทั้งหมด 11 ตาราง + ข้อมูลอาจารย์ 10 ท่านให้อัตโนมัติเมื่อเชื่อมต่อสำเร็จ ไม่ต้อง Import SQL เอง):

1. สมัครใช้งานฟรีที่ [TiDB Cloud](https://tidbcloud.com/) แล้วสร้าง Cluster แบบ **Serverless (Free)**
2. กด **Connect** เพื่อดูค่าเชื่อมต่อ (`Host`, `Port: 4000`, `User`, `Password`) และสร้าง Database ชื่อ `computer_department` (หรือใช้ `test` ก็ได้)
3. เข้า **Vercel Dashboard** → โปรเจกต์ `computer_project-wine` → **Settings** → **Environment Variables** แล้วเพิ่ม:
   - `DB_HOST` = ค่า Host จาก TiDB Cloud
   - `DB_PORT` = `4000`
   - `DB_NAME` = `computer_department`
   - `DB_USER` = ค่า User จาก TiDB Cloud
   - `DB_PASS` = รหัสผ่านจาก TiDB Cloud
   - `DB_SSL` = `true`
4. กด **Redeploy** ใน Vercel จากนั้นเปิด `/db-status` เพื่อยืนยันว่า `"connected": true` (แถบ Demo Mode จะหายไปอัตโนมัติ)

## บัญชีผู้ดูแลระบบเริ่มต้น
- **URL**: `/admin/login`
- **Username**: `admin`
- **Password**: `password`
