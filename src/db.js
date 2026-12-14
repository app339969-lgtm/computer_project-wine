const mysql = require('mysql2/promise');

let pool = null;
let lastDbError = null;

function getPool() {
    if (pool) return pool;

    const host = process.env.DB_HOST || '';
    const port = Number(process.env.DB_PORT || 3306);
    const database = process.env.DB_NAME || '';
    const user = process.env.DB_USER || '';
    const password = process.env.DB_PASS || '';

    if (!host || !database || !user) {
        lastDbError = 'Demo Mode: ยังไม่ได้ตั้งค่า Environment Variables สำหรับ MySQL';
        return null;
    }

    const config = {
        host,
        port,
        database,
        user,
        password,
        waitForConnections: true,
        connectionLimit: 5,
        charset: 'utf8mb4',
    };

    if (process.env.DB_SSL === 'true') {
        config.ssl = { rejectUnauthorized: false };
    }

    pool = mysql.createPool(config);
    return pool;
}

// In-memory demo store used when MySQL is not configured yet
const demoStore = {
    admins: [
        {
            id: 1,
            username: 'admin',
            // bcrypt hash for "password"
            password_hash: '$2a$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            full_name: 'ผู้ดูแลระบบ แผนกวิชาคอมพิวเตอร์',
            email: 'admin@compdept.ac.th',
        },
    ],
    teachers: [
        {
            id: 1,
            full_name: 'อ.ดร.สมชาย ใจดี',
            position: 'หัวหน้าแผนกวิชาคอมพิวเตอร์',
            specialty: 'วิศวกรรมซอฟต์แวร์, ระบบฐานข้อมูล และ Cloud Computing',
            education: 'ปร.ด. วิทยาการคอมพิวเตอร์',
            email: 'somchai@compdept.ac.th',
            phone: '02-123-4567 ต่อ 101',
            photo_url: 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80',
            display_order: 1,
        },
        {
            id: 2,
            full_name: 'อ.วิภาวรรณ ศรีสุข',
            position: 'อาจารย์ประจำสาขาเทคโนโลยีสารสนเทศ',
            specialty: 'การพัฒนาเว็บแอปพลิเคชัน, UI/UX Design และ Web Stack',
            education: 'วท.ม. เทคโนโลยีสารสนเทศ',
            email: 'wipawan@compdept.ac.th',
            phone: '02-123-4567 ต่อ 102',
            photo_url: 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&q=80',
            display_order: 2,
        },
        {
            id: 3,
            full_name: 'อ.กิตติพงษ์ รักเรียน',
            position: 'อาจารย์ประจำสาขาเครือข่ายและความปลอดภัย',
            specialty: 'Network Administration, Cybersecurity และ IoT',
            education: 'วศ.ม. วิศวกรรมคอมพิวเตอร์',
            email: 'kittipong@compdept.ac.th',
            phone: '02-123-4567 ต่อ 103',
            photo_url: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80',
            display_order: 3,
        },
    ],
    curriculum: [
        {
            id: 1,
            code: 'IT-VC-2567',
            title: 'สาขาวิชาเทคโนโลยีสารสนเทศ (ปวช.)',
            level: 'ปวช.',
            duration: '3 ปี',
            description: 'มุ่งเน้นการสร้างพื้นฐานด้านคอมพิวเตอร์ การเขียนโปรแกรมเบื้องต้น การพัฒนาเว็บไซต์ และระบบเครือข่ายพื้นฐาน',
            subjects_summary: 'การเขียนโปรแกรมเบื้องต้น, การพัฒนาเว็บ, ระบบฐานข้อมูลเบื้องต้น, เครือข่ายคอมพิวเตอร์',
            coordinator_id: 2,
        },
        {
            id: 2,
            code: 'IT-HVC-2567',
            title: 'สาขาวิชาเทคโนโลยีสารสนเทศ (ปวส.)',
            level: 'ปวส.',
            duration: '2 ปี',
            description: 'เจาะลึกการพัฒนาเว็บแอปพลิเคชันเต็มรูปแบบ การจัดการฐานข้อมูลระดับองค์กร ความมั่นคงปลอดภัยไซเบอร์ และโครงงานนวัตกรรมซอฟต์แวร์',
            subjects_summary: 'Full-Stack Web Development, Network Security, Mobile App, IoT Systems',
            coordinator_id: 1,
        },
        {
            id: 3,
            code: 'CS-HVC-2567',
            title: 'สาขาวิชาคอมพิวเตอร์ธุรกิจและดิจิทัล (ปวส.)',
            level: 'ปวส.',
            duration: '2 ปี',
            description: 'ผสานความรู้ด้านเทคโนโลยีสารสนเทศและการบริหารธุรกิจดิจิทัล การวิเคราะห์ข้อมูล และระบบสารสนเทศเพื่อการจัดการ',
            subjects_summary: 'ระบบสารสนเทศเพื่อการจัดการ, E-Commerce & Digital Marketing, การวิเคราะห์ข้อมูลธุรกิจ',
            coordinator_id: 3,
        },
    ],
    news: [
        {
            id: 1,
            title: 'เปิดรับสมัครนักศึกษาใหม่ แผนกวิชาคอมพิวเตอร์ ประจำปีการศึกษา 2569',
            slug: 'open-admission-2569',
            category: 'ประชาสัมพันธ์',
            summary: 'แผนกวิชาคอมพิวเตอร์เปิดรับสมัครนักศึกษาระดับ ปวช. และ ปวส. สาขาเทคโนโลยีสารสนเทศ พร้อมห้องปฏิบัติการทันสมัย',
            content: '<p>แผนกวิชาคอมพิวเตอร์เปิดรับสมัครนักศึกษาใหม่ประจำปีการศึกษา 2569 ทั้งในระดับ ปวช. และ ปวส. ผู้เรียนจะได้ฝึกปฏิบัติจริงในห้องปฏิบัติการคอมพิวเตอร์ความเร็วสูง</p>',
            image_url: 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80',
            is_published: 1,
            views: 142,
            author_id: 1,
            published_at: new Date().toISOString(),
        },
        {
            id: 2,
            title: 'นักศึกษาแผนกคอมพิวเตอร์คว้ารางวัลชนะเลิศการแข่งขันทักษะพัฒนาเว็บไซต์',
            slug: 'web-skills-award-2026',
            category: 'ผลงานนักศึกษา',
            summary: 'ทีมนักศึกษาชั้น ปวส.2 คว้ารางวัลเหรียญทองระดับภาค จากผลงานระบบบริหารจัดการข้อมูลอัจฉริยะ',
            content: '<p>ขอแสดงความยินดีกับทีมตัวแทนนักศึกษาแผนกวิชาคอมพิวเตอร์ ที่ได้รับรางวัลชนะเลิศอันดับ 1 การแข่งขันทักษะวิชาชีพ สาขาการพัฒนาเว็บไซต์และระบบฐานข้อมูล</p>',
            image_url: 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80',
            is_published: 1,
            views: 98,
            author_id: 1,
            published_at: new Date(Date.now() - 3 * 86400000).toISOString(),
        },
        {
            id: 3,
            title: 'อบรมเชิงปฏิบัติการ Cybersecurity & Cloud Fundamentals สำหรับนักศึกษา',
            slug: 'cybersecurity-workshop-2026',
            category: 'กิจกรรม',
            summary: 'แผนกวิชาคอมพิวเตอร์จัดอบรมเชิงปฏิบัติการเสริมทักษะความปลอดภัยไซเบอร์และการใช้งาน Cloud ยุคใหม่',
            content: '<p>แผนกวิชาคอมพิวเตอร์ร่วมกับผู้เชี่ยวชาญภาคอุตสาหกรรม จัดกิจกรรมอบรมเชิงปฏิบัติการหัวข้อ Cybersecurity & Cloud Fundamentals ให้แก่นักศึกษา</p>',
            image_url: 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800&q=80',
            is_published: 1,
            views: 76,
            author_id: 1,
            published_at: new Date(Date.now() - 7 * 86400000).toISOString(),
        },
    ],
    contacts: [],
};

async function query(sql, params = []) {
    const db = getPool();
    if (!db) return null;
    try {
        const [rows] = await db.execute(sql, params);
        lastDbError = null;
        return rows;
    } catch (err) {
        lastDbError = err.message;
        return null;
    }
}

function isUsingDemo() {
    return getPool() === null || lastDbError !== null;
}

module.exports = {
    getPool,
    query,
    demoStore,
    isUsingDemo,
    getLastDbError: () => lastDbError,
};
