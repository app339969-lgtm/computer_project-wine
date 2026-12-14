const mysql = require('mysql2/promise');

let pool = null;
let lastDbError = null;
let schemaReady = false;
let schemaPromise = null;

function shouldUseSsl(host, port) {
    if (process.env.DB_SSL === 'false') return false;
    if (process.env.DB_SSL === 'true' || Number(port) === 4000) return true;
    return /tidbcloud\.com|aivencloud\.com|psdb\.cloud/i.test(host);
}

function getPool() {
    if (pool) return pool;

    const host = (process.env.DB_HOST || '').trim();
    const port = Number(process.env.DB_PORT || 3306);
    const database = (process.env.DB_NAME || '').trim();
    const user = (process.env.DB_USER || '').trim();
    const password = process.env.DB_PASS || '';

    if (!host || !database || !user) {
        lastDbError = 'ยังไม่ได้ตั้งค่า Environment Variables สำหรับ MySQL (DB_HOST, DB_NAME, DB_USER, DB_PASS)';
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

    if (shouldUseSsl(host, port)) {
        config.ssl = { minVersion: 'TLSv1.2', rejectUnauthorized: true };
    }

    pool = mysql.createPool(config);
    return pool;
}

const demoStore = {
    admins: [
        {
            id: 1,
            username: 'admin',
            password_hash: '$2a$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // "password"
            full_name: 'ผู้ดูแลระบบ แผนกวิชาคอมพิวเตอร์',
            email: 'admin@compdept.ac.th',
            role: 'Super Admin',
        },
    ],
    departmentInfo: {
        id: 1,
        dept_name: 'แผนกวิชาคอมพิวเตอร์',
        intro: 'แหล่งผลิตนักพัฒนาซอฟต์แวร์ ผู้เชี่ยวชาญเครือข่าย และนวัตกรดิจิทัลสู่ตลาดแรงงานยุคใหม่',
        history: 'แผนกวิชาคอมพิวเตอร์ก่อตั้งขึ้นเพื่อพัฒนากำลังคนด้านเทคโนโลยีสารสนเทศและคอมพิวเตอร์อย่างครบวงจร ทั้งภาคทฤษฎีและภาคปฏิบัติในห้องปฏิบัติการที่ทันสมัย มีความร่วมมือกับสถานประกอบการชั้นนำเพื่อให้นักศึกษาพร้อมทำงานจริงทันทีหลังสำเร็จการศึกษา',
        vision: 'เป็นผู้นำในการผลิตกำลังคนด้านเทคโนโลยีดิจิทัลและนวัตกรรมซอฟต์แวร์ที่มีคุณภาพ มีคุณธรรม และพร้อมแข่งขันในระดับสากล',
        mission: '1. จัดการเรียนการสอนที่ทันสมัยสอดคล้องกับอุตสาหกรรมไอที\n2. ส่งเสริมโครงงานและทักษะวิชาชีพ\n3. พัฒนาห้องปฏิบัติการและคณาจารย์อย่างต่อเนื่อง\n4. บริการวิชาการด้านไอทีแก่ชุมชนและสถานประกอบการ',
        philosophy: 'ความรู้คู่คุณธรรม นำเทคโนโลยีสร้างสรรค์สังคม',
    },
    teachers: [
        { id: 1, full_name: 'อ.ดร.สมชาย ใจดี', position: 'หัวหน้าแผนกวิชาคอมพิวเตอร์', specialty: 'วิศวกรรมซอฟต์แวร์ และ Cloud Computing', education: 'ปร.ด. วิทยาการคอมพิวเตอร์', email: 'somchai@compdept.ac.th', phone: '02-123-4567 ต่อ 101', photo_url: 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80', display_order: 1 },
        { id: 2, full_name: 'อ.วิภาวรรณ ศรีสุข', position: 'รองหัวหน้าแผนก / อาจารย์ประจำ', specialty: 'Full-Stack Web Development และ UI/UX', education: 'วท.ม. เทคโนโลยีสารสนเทศ', email: 'wipawan@compdept.ac.th', phone: '02-123-4567 ต่อ 102', photo_url: 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&q=80', display_order: 2 },
        { id: 3, full_name: 'อ.กิตติพงษ์ รักเรียน', position: 'อาจารย์ประจำสาขาเครือข่าย', specialty: 'Network Security และ Linux Server', education: 'วศ.ม. วิศวกรรมคอมพิวเตอร์', email: 'kittipong@compdept.ac.th', phone: '02-123-4567 ต่อ 103', photo_url: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80', display_order: 3 },
        { id: 4, full_name: 'อ.ณัฐธิดา วงศ์คำ', position: 'อาจารย์ประจำสาขาฐานข้อมูล', specialty: 'Database Systems และ Data Analytics', education: 'วท.ม. วิทยาการข้อมูล', email: 'natthida@compdept.ac.th', phone: '02-123-4567 ต่อ 104', photo_url: 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&q=80', display_order: 4 },
        { id: 5, full_name: 'อ.ธนากร มั่นคง', position: 'อาจารย์ประจำสาขา IoT', specialty: 'IoT, Embedded Systems และ Microcontrollers', education: 'วศ.ม. วิศวกรรมไฟฟ้าและคอมพิวเตอร์', email: 'thanakorn@compdept.ac.th', phone: '02-123-4567 ต่อ 105', photo_url: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&q=80', display_order: 5 },
        { id: 6, full_name: 'อ.ปิยะนุช แก้วใส', position: 'อาจารย์ประจำสาขามัลติมีเดีย', specialty: 'Graphic Design, 3D Animation และ Motion', education: 'ศศ.ม. คอมพิวเตอร์กราฟิก', email: 'piyanuch@compdept.ac.th', phone: '02-123-4567 ต่อ 106', photo_url: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&q=80', display_order: 6 },
        { id: 7, full_name: 'อ.ศุภชัย เจริญผล', position: 'อาจารย์ประจำสาขาซอฟต์แวร์', specialty: 'Mobile App Development (Flutter & Android)', education: 'วท.ม. วิศวกรรมซอฟต์แวร์', email: 'supachai@compdept.ac.th', phone: '02-123-4567 ต่อ 107', photo_url: 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=400&q=80', display_order: 7 },
        { id: 8, full_name: 'อ.อรวรรณ สุขใจ', position: 'อาจารย์ประจำสาขาคอมพิวเตอร์ธุรกิจ', specialty: 'E-Commerce, ERP และ Digital Marketing', education: 'บธ.ม. ระบบสารสนเทศ', email: 'orawan@compdept.ac.th', phone: '02-123-4567 ต่อ 108', photo_url: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&q=80', display_order: 8 },
        { id: 9, full_name: 'อ.ปฐมพงศ์ ภูมิใจ', position: 'อาจารย์ประจำสาขา AI', specialty: 'Machine Learning, Python และ Computer Vision', education: 'วท.ม. ปัญญาประดิษฐ์', email: 'pathompong@compdept.ac.th', phone: '02-123-4567 ต่อ 109', photo_url: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&q=80', display_order: 9 },
        { id: 10, full_name: 'อ.กมลชนก ทองดี', position: 'อาจารย์ประจำและแนะแนวอาชีพ', specialty: 'Software Testing, QA และ Agile Project Management', education: 'ค.อ.ม. คอมพิวเตอร์ศึกษา', email: 'kamonchanok@compdept.ac.th', phone: '02-123-4567 ต่อ 110', photo_url: 'https://images.unsplash.com/photo-1554151228-14d9def656e4?w=400&q=80', display_order: 10 },
    ],
    curriculum: [
        { id: 1, code: 'IT-VC-2567', title: 'สาขาวิชาเทคโนโลยีสารสนเทศ (ปวช.)', level: 'ปวช.', duration: '3 ปี', description: 'ปูพื้นฐานการเขียนโปรแกรม การพัฒนาเว็บไซต์ ระบบเครือข่าย และกราฟิกมัลติมีเดีย', subjects_summary: 'การเขียนโปรแกรมเบื้องต้น, HTML/CSS/JS, ฐานข้อมูลเบื้องต้น, เครือข่ายคอมพิวเตอร์', eligibility: 'สำเร็จการศึกษาระดับมัธยมศึกษาตอนต้น (ม.3) หรือเทียบเท่า', coordinator_id: 2 },
        { id: 2, code: 'IT-HVC-2567', title: 'สาขาวิชาเทคโนโลยีสารสนเทศ (ปวส.)', level: 'ปวส.', duration: '2 ปี', description: 'เจาะลึกการพัฒนาเว็บแอปพลิเคชันเต็มรูปแบบ ฐานข้อมูลองค์กร ความปลอดภัยไซเบอร์ และโครงงานจริง', subjects_summary: 'Full-Stack Web Development, Database Design, Network Security, Mobile App, IoT', eligibility: 'สำเร็จการศึกษาระดับ ปวช. หรือ ม.6 หรือเทียบเท่า', coordinator_id: 1 },
        { id: 3, code: 'CS-HVC-2567', title: 'สาขาวิชาคอมพิวเตอร์ธุรกิจและดิจิทัล (ปวส.)', level: 'ปวส.', duration: '2 ปี', description: 'ผสานไอทีและธุรกิจดิจิทัล การวิเคราะห์ข้อมูล ระบบ ERP และ E-Commerce', subjects_summary: 'ระบบสารสนเทศเพื่อการจัดการ, E-Commerce, Data Analytics, Digital Marketing', eligibility: 'สำเร็จการศึกษาระดับ ปวช. หรือ ม.6 หรือเทียบเท่า', coordinator_id: 8 },
    ],
    news: [
        { id: 1, title: 'เปิดรับสมัครนักศึกษาใหม่ แผนกวิชาคอมพิวเตอร์ ประจำปีการศึกษา 2569', slug: 'open-admission-2569', category: 'ข่าวรับสมัครนักเรียน', summary: 'เปิดรับสมัครนักศึกษาระดับ ปวช. และ ปวส. สาขาเทคโนโลยีสารสนเทศ พร้อมทุนการศึกษา', content: '<p>แผนกวิชาคอมพิวเตอร์เปิดรับสมัครนักศึกษาใหม่ประจำปีการศึกษา 2569 ทั้งระดับ ปวช. และ ปวส. สมัครได้ตั้งแต่วันนี้เป็นต้นไป</p>', image_url: 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80', is_published: 1, views: 142, author_id: 1, published_at: new Date().toISOString() },
        { id: 2, title: 'นักศึกษาแผนกคอมพิวเตอร์คว้ารางวัลชนะเลิศทักษะพัฒนาเว็บไซต์', slug: 'web-skills-award-2026', category: 'ข่าวสารจากแผนก', summary: 'ทีมนักศึกษา ปวส.2 คว้าเหรียญทองระดับภาค จากผลงานระบบบริหารจัดการข้อมูลอัจฉริยะ', content: '<p>ขอแสดงความยินดีกับทีมตัวแทนนักศึกษาแผนกวิชาคอมพิวเตอร์ ที่ได้รับรางวัลชนะเลิศอันดับ 1 การแข่งขันทักษะวิชาชีพ</p>', image_url: 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80', is_published: 1, views: 98, author_id: 1, published_at: new Date(Date.now() - 3 * 86400000).toISOString() },
        { id: 3, title: 'อบรมเชิงปฏิบัติการ Cybersecurity & Cloud Fundamentals', slug: 'cybersecurity-workshop-2026', category: 'ข่าวกิจกรรม', summary: 'จัดอบรมเสริมทักษะความปลอดภัยไซเบอร์และการใช้งาน Cloud ยุคใหม่ให้นักศึกษา', content: '<p>แผนกวิชาคอมพิวเตอร์ร่วมกับผู้เชี่ยวชาญภาคอุตสาหกรรม จัดกิจกรรมอบรมเชิงปฏิบัติการหัวข้อ Cybersecurity & Cloud Fundamentals</p>', image_url: 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800&q=80', is_published: 1, views: 76, author_id: 1, published_at: new Date(Date.now() - 7 * 86400000).toISOString() },
        { id: 4, title: 'ประกาศกำหนดการปฐมนิเทศนักศึกษาใหม่ ประจำปีการศึกษา 2569', slug: 'orientation-2569', category: 'ข่าวประกาศ', summary: 'ขอให้นักศึกษาใหม่ทุกคนเข้าร่วมปฐมนิเทศและรับฟังแนวทางการเรียนการสอน', content: '<p>กำหนดการปฐมนิเทศนักศึกษาใหม่ ณ หอประชุมใหญ่ เวลา 08.30 น. เป็นต้นไป</p>', image_url: 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800&q=80', is_published: 1, views: 54, author_id: 1, published_at: new Date(Date.now() - 10 * 86400000).toISOString() },
    ],
    banners: [
        { id: 1, title: 'ยินดีต้อนรับสู่แผนกวิชาคอมพิวเตอร์', subtitle: 'สร้างนักพัฒนาซอฟต์แวร์และผู้เชี่ยวชาญเทคโนโลยีดิจิทัลยุคใหม่', image_url: 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1200&q=80', link_url: '/curriculum', display_order: 1 },
        { id: 2, title: 'เปิดรับสมัครนักศึกษาใหม่ ปวช. / ปวส.', subtitle: 'เรียนรู้จากการลงมือปฏิบัติจริงในห้องปฏิบัติการคอมพิวเตอร์ที่ทันสมัย', image_url: 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=1200&q=80', link_url: '/news', display_order: 2 },
    ],
    activities: [
        { id: 1, title: 'ค่ายพัฒนาทักษะการเขียนโปรแกรมและ Hackathon 2026', description: 'กิจกรรมฝึกพัฒนาเว็บแอปพลิเคชันและแข่งขันสร้างต้นแบบนวัตกรรมภายใน 24 ชั่วโมง', activity_date: '2026-11-15', cover_url: 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=800&q=80' },
        { id: 2, title: 'ศึกษาดูงานศูนย์ข้อมูลและบริษัทซอฟต์แวร์ชั้นนำ', description: 'พานักศึกษา ปวส. เข้าเยี่ยมชมการทำงานจริงของทีมวิศวกรซอฟต์แวร์และ Data Center', activity_date: '2026-10-20', cover_url: 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&q=80' },
    ],
    activityImages: [
        { id: 1, activity_id: 1, image_url: 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=800&q=80', caption: 'บรรยากาศการระดมสมองทีมนักศึกษา' },
        { id: 2, activity_id: 1, image_url: 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80', caption: 'การนำเสนอผลงานรอบชิงชนะเลิศ' },
        { id: 3, activity_id: 2, image_url: 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&q=80', caption: 'เยี่ยมชมห้อง Server และ Data Center' },
    ],
    contactInfo: {
        id: 1,
        address: 'อาคารเทคโนโลยีสารสนเทศ ชั้น 2 วิทยาลัยเทคนิคตัวอย่าง 123 ถ.พหลโยธิน กรุงเทพฯ 10900',
        phone: '02-123-4567',
        email: 'computer@college.ac.th',
        map_embed_url: 'https://www.google.com/maps?q=Bangkok&output=embed',
        other_channels: 'Facebook: แผนกวิชาคอมพิวเตอร์ | Line OA: @compdept',
    },
    contacts: [],
    faqs: [
        { id: 1, category: 'การสมัครเรียน', question: 'สามารถสมัครเรียนระดับ ปวช. และ ปวส. ได้ในช่วงเวลาใด?', answer: 'เปิดรับสมัครรอบโควตาตั้งแต่เดือนพฤศจิกายน–มกราคม และรอบปกติเดือนกุมภาพันธ์–เมษายนของทุกปี', display_order: 1 },
        { id: 2, category: 'หลักสูตร', question: 'หลักสูตรเทคโนโลยีสารสนเทศเน้นเรียนด้านใดเป็นหลัก?', answer: 'เน้นการเขียนโปรแกรม พัฒนาเว็บไซต์ ระบบฐานข้อมูล เครือข่ายคอมพิวเตอร์ และโครงงานนวัตกรรมซอฟต์แวร์', display_order: 2 },
        { id: 3, category: 'การเรียน', question: 'นักศึกษาต้องมีคอมพิวเตอร์โน้ตบุ๊กส่วนตัวหรือไม่?', answer: 'แผนกมีห้องปฏิบัติการคอมพิวเตอร์ให้นักศึกษาใช้งานครบทุกคน แต่หากมีโน้ตบุ๊กส่วนตัวจะช่วยให้ฝึกทบทวนนอกเวลาได้สะดวกขึ้น', display_order: 3 },
    ],
};

const DDL_STATEMENTS = [
    `CREATE TABLE IF NOT EXISTS admins (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        full_name VARCHAR(120) NOT NULL,
        email VARCHAR(120) NOT NULL,
        role VARCHAR(40) NOT NULL DEFAULT 'admin',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`,
    `CREATE TABLE IF NOT EXISTS department_info (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        dept_name VARCHAR(180) NOT NULL,
        intro TEXT NOT NULL,
        history TEXT NOT NULL,
        vision TEXT NOT NULL,
        mission TEXT NOT NULL,
        philosophy TEXT NOT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`,
    `CREATE TABLE IF NOT EXISTS teachers (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(150) NOT NULL,
        position VARCHAR(120) NOT NULL,
        specialty VARCHAR(200) NOT NULL,
        education VARCHAR(200) DEFAULT '',
        email VARCHAR(120) DEFAULT '',
        phone VARCHAR(40) DEFAULT '',
        photo_url VARCHAR(255) DEFAULT '',
        display_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`,
    `CREATE TABLE IF NOT EXISTS curriculum (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(30) NOT NULL,
        title VARCHAR(180) NOT NULL,
        level VARCHAR(60) NOT NULL,
        duration VARCHAR(60) NOT NULL,
        description TEXT NOT NULL,
        subjects_summary TEXT NOT NULL,
        eligibility TEXT NOT NULL,
        coordinator_id INT UNSIGNED NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`,
    `CREATE TABLE IF NOT EXISTS news (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL UNIQUE,
        category VARCHAR(80) NOT NULL DEFAULT 'ข่าวประกาศ',
        summary TEXT NOT NULL,
        content LONGTEXT NOT NULL,
        image_url VARCHAR(255) DEFAULT '',
        is_published TINYINT(1) NOT NULL DEFAULT 1,
        views INT UNSIGNED NOT NULL DEFAULT 0,
        author_id INT UNSIGNED NULL,
        published_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`,
    `CREATE TABLE IF NOT EXISTS activities (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(200) NOT NULL,
        description TEXT NOT NULL,
        activity_date DATE NOT NULL,
        cover_url VARCHAR(255) DEFAULT '',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`,
    `CREATE TABLE IF NOT EXISTS activity_images (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        activity_id INT UNSIGNED NOT NULL,
        image_url VARCHAR(255) NOT NULL,
        caption VARCHAR(200) DEFAULT ''
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`,
    `CREATE TABLE IF NOT EXISTS banners (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(180) NOT NULL,
        subtitle VARCHAR(255) DEFAULT '',
        image_url VARCHAR(255) NOT NULL,
        link_url VARCHAR(255) DEFAULT '',
        display_order INT DEFAULT 0
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`,
    `CREATE TABLE IF NOT EXISTS contact_info (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        address TEXT NOT NULL,
        phone VARCHAR(60) NOT NULL,
        email VARCHAR(120) NOT NULL,
        map_embed_url TEXT NOT NULL,
        other_channels TEXT DEFAULT ''
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`,
    `CREATE TABLE IF NOT EXISTS contacts (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        sender_name VARCHAR(120) NOT NULL,
        sender_email VARCHAR(120) NOT NULL,
        phone VARCHAR(30) DEFAULT '',
        subject VARCHAR(200) NOT NULL,
        message TEXT NOT NULL,
        is_read TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`,
    `CREATE TABLE IF NOT EXISTS faqs (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        category VARCHAR(80) NOT NULL DEFAULT 'การสมัครเรียน',
        question VARCHAR(255) NOT NULL,
        answer TEXT NOT NULL,
        display_order INT DEFAULT 0
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`,
];

async function ensureSchema() {
    if (schemaReady) return true;
    const db = getPool();
    if (!db) return false;
    if (schemaPromise) return schemaPromise;

    schemaPromise = (async () => {
        try {
            for (const ddl of DDL_STATEMENTS) {
                await db.query(ddl);
            }

            const [adminCount] = await db.query('SELECT COUNT(*) AS cnt FROM admins');
            if ((adminCount[0]?.cnt || 0) === 0) {
                const a = demoStore.admins[0];
                await db.execute(
                    'INSERT IGNORE INTO admins (id, username, password_hash, full_name, email, role) VALUES (?, ?, ?, ?, ?, ?)',
                    [a.id, a.username, a.password_hash, a.full_name, a.email, a.role]
                );
            }

            const [deptCount] = await db.query('SELECT COUNT(*) AS cnt FROM department_info');
            if ((deptCount[0]?.cnt || 0) === 0) {
                const di = demoStore.departmentInfo;
                await db.execute(
                    'INSERT IGNORE INTO department_info (id, dept_name, intro, history, vision, mission, philosophy) VALUES (?, ?, ?, ?, ?, ?, ?)',
                    [di.id, di.dept_name, di.intro, di.history, di.vision, di.mission, di.philosophy]
                );
            }

            const [teacherCount] = await db.query('SELECT COUNT(*) AS cnt FROM teachers');
            if ((teacherCount[0]?.cnt || 0) === 0) {
                for (const t of demoStore.teachers) {
                    await db.execute(
                        'INSERT IGNORE INTO teachers (id, full_name, position, specialty, education, email, phone, photo_url, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        [t.id, t.full_name, t.position, t.specialty, t.education, t.email, t.phone, t.photo_url, t.display_order]
                    );
                }
            }

            const [currCount] = await db.query('SELECT COUNT(*) AS cnt FROM curriculum');
            if ((currCount[0]?.cnt || 0) === 0) {
                for (const c of demoStore.curriculum) {
                    await db.execute(
                        'INSERT IGNORE INTO curriculum (id, code, title, level, duration, description, subjects_summary, eligibility, coordinator_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        [c.id, c.code, c.title, c.level, c.duration, c.description, c.subjects_summary, c.eligibility, c.coordinator_id]
                    );
                }
            }

            const [newsCount] = await db.query('SELECT COUNT(*) AS cnt FROM news');
            if ((newsCount[0]?.cnt || 0) === 0) {
                for (const n of demoStore.news) {
                    await db.execute(
                        'INSERT IGNORE INTO news (id, title, slug, category, summary, content, image_url, is_published, views, author_id, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())',
                        [n.id, n.title, n.slug, n.category, n.summary, n.content, n.image_url, n.is_published, n.views, n.author_id]
                    );
                }
            }

            const [bannerCount] = await db.query('SELECT COUNT(*) AS cnt FROM banners');
            if ((bannerCount[0]?.cnt || 0) === 0) {
                for (const b of demoStore.banners) {
                    await db.execute(
                        'INSERT IGNORE INTO banners (id, title, subtitle, image_url, link_url, display_order) VALUES (?, ?, ?, ?, ?, ?)',
                        [b.id, b.title, b.subtitle, b.image_url, b.link_url, b.display_order]
                    );
                }
            }

            const [actCount] = await db.query('SELECT COUNT(*) AS cnt FROM activities');
            if ((actCount[0]?.cnt || 0) === 0) {
                for (const act of demoStore.activities) {
                    await db.execute(
                        'INSERT IGNORE INTO activities (id, title, description, activity_date, cover_url) VALUES (?, ?, ?, ?, ?)',
                        [act.id, act.title, act.description, act.activity_date, act.cover_url]
                    );
                }
                for (const img of demoStore.activityImages) {
                    await db.execute(
                        'INSERT IGNORE INTO activity_images (id, activity_id, image_url, caption) VALUES (?, ?, ?, ?)',
                        [img.id, img.activity_id, img.image_url, img.caption]
                    );
                }
            }

            const [ciCount] = await db.query('SELECT COUNT(*) AS cnt FROM contact_info');
            if ((ciCount[0]?.cnt || 0) === 0) {
                const ci = demoStore.contactInfo;
                await db.execute(
                    'INSERT IGNORE INTO contact_info (id, address, phone, email, map_embed_url, other_channels) VALUES (?, ?, ?, ?, ?, ?)',
                    [ci.id, ci.address, ci.phone, ci.email, ci.map_embed_url, ci.other_channels]
                );
            }

            const [faqCount] = await db.query('SELECT COUNT(*) AS cnt FROM faqs');
            if ((faqCount[0]?.cnt || 0) === 0) {
                for (const f of demoStore.faqs) {
                    await db.execute(
                        'INSERT IGNORE INTO faqs (id, category, question, answer, display_order) VALUES (?, ?, ?, ?, ?)',
                        [f.id, f.category, f.question, f.answer, f.display_order]
                    );
                }
            }

            schemaReady = true;
            lastDbError = null;
            return true;
        } catch (err) {
            lastDbError = err.message;
            return false;
        } finally {
            schemaPromise = null;
        }
    })();

    return schemaPromise;
}

async function query(sql, params = []) {
    const db = getPool();
    if (!db) return null;
    await ensureSchema();
    try {
        const [rows] = await db.execute(sql, params);
        lastDbError = null;
        return rows;
    } catch (err) {
        lastDbError = err.message;
        return null;
    }
}

module.exports = {
    getPool,
    ensureSchema,
    query,
    demoStore,
    isSchemaReady: () => schemaReady,
    getLastDbError: () => lastDbError,
};
