-- ============================================================================
-- Computer Department Public Relations Website - Full MySQL Schema & Seed Data
-- ============================================================================

CREATE DATABASE IF NOT EXISTS computer_department
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE computer_department;

-- 1. Admins Table
CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    role VARCHAR(40) NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Department Info Table
CREATE TABLE IF NOT EXISTS department_info (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    dept_name VARCHAR(180) NOT NULL,
    intro TEXT NOT NULL,
    history TEXT NOT NULL,
    vision TEXT NOT NULL,
    mission TEXT NOT NULL,
    philosophy TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Teachers Table (10 Teachers)
CREATE TABLE IF NOT EXISTS teachers (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Curriculum Table (FK -> teachers.id)
CREATE TABLE IF NOT EXISTS curriculum (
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
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_curriculum_coordinator
        FOREIGN KEY (coordinator_id) REFERENCES teachers(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. News Table (FK -> admins.id)
CREATE TABLE IF NOT EXISTS news (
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
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_news_author
        FOREIGN KEY (author_id) REFERENCES admins(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Activities & Gallery Album Tables
CREATE TABLE IF NOT EXISTS activities (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    activity_date DATE NOT NULL,
    cover_url VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS activity_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id INT UNSIGNED NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    caption VARCHAR(200) DEFAULT '',
    CONSTRAINT fk_activity_images_activity
        FOREIGN KEY (activity_id) REFERENCES activities(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Banners Table
CREATE TABLE IF NOT EXISTS banners (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    subtitle VARCHAR(255) DEFAULT '',
    image_url VARCHAR(255) NOT NULL,
    link_url VARCHAR(255) DEFAULT '',
    display_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Contact Info & Contact Messages
CREATE TABLE IF NOT EXISTS contact_info (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    address TEXT NOT NULL,
    phone VARCHAR(60) NOT NULL,
    email VARCHAR(120) NOT NULL,
    map_embed_url TEXT NOT NULL,
    other_channels TEXT DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contacts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(120) NOT NULL,
    sender_email VARCHAR(120) NOT NULL,
    phone VARCHAR(30) DEFAULT '',
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. FAQ Table
CREATE TABLE IF NOT EXISTS faqs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(80) NOT NULL DEFAULT 'การสมัครเรียน',
    question VARCHAR(255) NOT NULL,
    answer TEXT NOT NULL,
    display_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Seed Data (Admin: admin / password)
-- ============================================================================
INSERT INTO admins (id, username, password_hash, full_name, email, role) VALUES
(1, 'admin', '$2a$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ผู้ดูแลระบบ แผนกวิชาคอมพิวเตอร์', 'admin@compdept.ac.th', 'Super Admin')
ON DUPLICATE KEY UPDATE username = VALUES(username);

INSERT INTO department_info (id, dept_name, intro, history, vision, mission, philosophy) VALUES
(1, 'แผนกวิชาคอมพิวเตอร์',
 'แหล่งผลิตนักพัฒนาซอฟต์แวร์ ผู้เชี่ยวชาญเครือข่าย และนวัตกรดิจิทัลสู่ตลาดแรงงานยุคใหม่',
 'แผนกวิชาคอมพิวเตอร์ก่อตั้งขึ้นเพื่อพัฒนากำลังคนด้านเทคโนโลยีสารสนเทศและคอมพิวเตอร์อย่างครบวงจร ทั้งภาคทฤษฎีและภาคปฏิบัติในห้องปฏิบัติการที่ทันสมัย',
 'เป็นผู้นำในการผลิตกำลังคนด้านเทคโนโลยีดิจิทัลและนวัตกรรมซอฟต์แวร์ที่มีคุณภาพ มีคุณธรรม และพร้อมแข่งขันในระดับสากล',
 '1. จัดการเรียนการสอนที่ทันสมัยสอดคล้องกับอุตสาหกรรมไอที 2. ส่งเสริมโครงงานและทักษะวิชาชีพ 3. พัฒนาห้องปฏิบัติการและคณาจารย์อย่างต่อเนื่อง',
 'ความรู้คู่คุณธรรม นำเทคโนโลยีสร้างสรรค์สังคม')
ON DUPLICATE KEY UPDATE dept_name = VALUES(dept_name);

INSERT INTO teachers (id, full_name, position, specialty, education, email, phone, photo_url, display_order) VALUES
(1, 'อ.ดร.สมชาย ใจดี', 'หัวหน้าแผนกวิชาคอมพิวเตอร์', 'วิศวกรรมซอฟต์แวร์ และ Cloud Computing', 'ปร.ด. วิทยาการคอมพิวเตอร์', 'somchai@compdept.ac.th', '02-123-4567 ต่อ 101', 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80', 1),
(2, 'อ.วิภาวรรณ ศรีสุข', 'รองหัวหน้าแผนก / อาจารย์ประจำ', 'Full-Stack Web Development และ UI/UX', 'วท.ม. เทคโนโลยีสารสนเทศ', 'wipawan@compdept.ac.th', '02-123-4567 ต่อ 102', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&q=80', 2),
(3, 'อ.กิตติพงษ์ รักเรียน', 'อาจารย์ประจำสาขาเครือข่าย', 'Network Security และ Linux Server', 'วศ.ม. วิศวกรรมคอมพิวเตอร์', 'kittipong@compdept.ac.th', '02-123-4567 ต่อ 103', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80', 3),
(4, 'อ.ณัฐธิดา วงศ์คำ', 'อาจารย์ประจำสาขาฐานข้อมูล', 'Database Systems และ Data Analytics', 'วท.ม. วิทยาการข้อมูล', 'natthida@compdept.ac.th', '02-123-4567 ต่อ 104', 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&q=80', 4),
(5, 'อ.ธนากร มั่นคง', 'อาจารย์ประจำสาขา IoT', 'IoT, Embedded Systems และ Microcontrollers', 'วศ.ม. วิศวกรรมไฟฟ้าและคอมพิวเตอร์', 'thanakorn@compdept.ac.th', '02-123-4567 ต่อ 105', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&q=80', 5),
(6, 'อ.ปิยะนุช แก้วใส', 'อาจารย์ประจำสาขามัลติมีเดีย', 'Graphic Design, 3D Animation และ Motion', 'ศศ.ม. คอมพิวเตอร์กราฟิก', 'piyanuch@compdept.ac.th', '02-123-4567 ต่อ 106', 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&q=80', 6),
(7, 'อ.ศุภชัย เจริญผล', 'อาจารย์ประจำสาขาซอฟต์แวร์', 'Mobile App Development (Flutter & Android)', 'วท.ม. วิศวกรรมซอฟต์แวร์', 'supachai@compdept.ac.th', '02-123-4567 ต่อ 107', 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=400&q=80', 7),
(8, 'อ.อรวรรณ สุขใจ', 'อาจารย์ประจำสาขาคอมพิวเตอร์ธุรกิจ', 'E-Commerce, ERP และ Digital Marketing', 'บธ.ม. ระบบสารสนเทศ', 'orawan@compdept.ac.th', '02-123-4567 ต่อ 108', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&q=80', 8),
(9, 'อ.ปฐมพงศ์ ภูมิใจ', 'อาจารย์ประจำสาขา AI', 'Machine Learning, Python และ Computer Vision', 'วท.ม. ปัญญาประดิษฐ์', 'pathompong@compdept.ac.th', '02-123-4567 ต่อ 109', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&q=80', 9),
(10, 'อ.กมลชนก ทองดี', 'อาจารย์ประจำและแนะแนวอาชีพ', 'Software Testing, QA และ Agile Project Management', 'ค.อ.ม. คอมพิวเตอร์ศึกษา', 'kamonchanok@compdept.ac.th', '02-123-4567 ต่อ 110', 'https://images.unsplash.com/photo-1554151228-14d9def656e4?w=400&q=80', 10)
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

INSERT INTO curriculum (id, code, title, level, duration, description, subjects_summary, eligibility, coordinator_id) VALUES
(1, 'IT-VC-2567', 'สาขาวิชาเทคโนโลยีสารสนเทศ (ปวช.)', 'ปวช.', '3 ปี', 'ปูพื้นฐานการเขียนโปรแกรม การพัฒนาเว็บไซต์ ระบบเครือข่าย และกราฟิกมัลติมีเดีย', 'การเขียนโปรแกรมเบื้องต้น, HTML/CSS/JS, ฐานข้อมูลเบื้องต้น, เครือข่ายคอมพิวเตอร์', 'สำเร็จการศึกษาระดับมัธยมศึกษาตอนต้น (ม.3) หรือเทียบเท่า', 2),
(2, 'IT-HVC-2567', 'สาขาวิชาเทคโนโลยีสารสนเทศ (ปวส.)', 'ปวส.', '2 ปี', 'เจาะลึกการพัฒนาเว็บแอปพลิเคชันเต็มรูปแบบ ฐานข้อมูลองค์กร ความปลอดภัยไซเบอร์ และโครงงานจริง', 'Full-Stack Web Development, Database Design, Network Security, Mobile App, IoT', 'สำเร็จการศึกษาระดับ ปวช. หรือ ม.6 หรือเทียบเท่า', 1),
(3, 'CS-HVC-2567', 'สาขาวิชาคอมพิวเตอร์ธุรกิจและดิจิทัล (ปวส.)', 'ปวส.', '2 ปี', 'ผสานไอทีและธุรกิจดิจิทัล การวิเคราะห์ข้อมูล ระบบ ERP และ E-Commerce', 'ระบบสารสนเทศเพื่อการจัดการ, E-Commerce, Data Analytics, Digital Marketing', 'สำเร็จการศึกษาระดับ ปวช. หรือ ม.6 หรือเทียบเท่า', 8)
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO news (id, title, slug, category, summary, content, image_url, is_published, views, author_id, published_at) VALUES
(1, 'เปิดรับสมัครนักศึกษาใหม่ แผนกวิชาคอมพิวเตอร์ ประจำปีการศึกษา 2569', 'open-admission-2569', 'ข่าวรับสมัครนักเรียน', 'เปิดรับสมัครนักศึกษาระดับ ปวช. และ ปวส. สาขาเทคโนโลยีสารสนเทศ พร้อมทุนการศึกษา', '<p>แผนกวิชาคอมพิวเตอร์เปิดรับสมัครนักศึกษาใหม่ประจำปีการศึกษา 2569 ทั้งระดับ ปวช. และ ปวส. สมัครได้ตั้งแต่วันนี้เป็นต้นไป</p>', 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80', 1, 142, 1, NOW()),
(2, 'นักศึกษาแผนกคอมพิวเตอร์คว้ารางวัลชนะเลิศทักษะพัฒนาเว็บไซต์', 'web-skills-award-2026', 'ข่าวสารจากแผนก', 'ทีมนักศึกษา ปวส.2 คว้าเหรียญทองระดับภาค จากผลงานระบบบริหารจัดการข้อมูลอัจฉริยะ', '<p>ขอแสดงความยินดีกับทีมตัวแทนนักศึกษาแผนกวิชาคอมพิวเตอร์ ที่ได้รับรางวัลชนะเลิศอันดับ 1 การแข่งขันทักษะวิชาชีพ</p>', 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80', 1, 98, 1, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(3, 'อบรมเชิงปฏิบัติการ Cybersecurity & Cloud Fundamentals', 'cybersecurity-workshop-2026', 'ข่าวกิจกรรม', 'จัดอบรมเสริมทักษะความปลอดภัยไซเบอร์และการใช้งาน Cloud ยุคใหม่ให้นักศึกษา', '<p>แผนกวิชาคอมพิวเตอร์ร่วมกับผู้เชี่ยวชาญภาคอุตสาหกรรม จัดกิจกรรมอบรมเชิงปฏิบัติการหัวข้อ Cybersecurity & Cloud Fundamentals</p>', 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800&q=80', 1, 76, 1, DATE_SUB(NOW(), INTERVAL 7 DAY)),
(4, 'ประกาศกำหนดการปฐมนิเทศนักศึกษาใหม่ ประจำปีการศึกษา 2569', 'orientation-2569', 'ข่าวประกาศ', 'ขอให้นักศึกษาใหม่ทุกคนเข้าร่วมปฐมนิเทศและรับฟังแนวทางการเรียนการสอน', '<p>กำหนดการปฐมนิเทศนักศึกษาใหม่ ณ หอประชุมใหญ่ เวลา 08.30 น. เป็นต้นไป แต่งกายชุดนักศึกษาเรียบร้อย</p>', 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800&q=80', 1, 54, 1, DATE_SUB(NOW(), INTERVAL 10 DAY))
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO banners (id, title, subtitle, image_url, link_url, display_order) VALUES
(1, 'ยินดีต้อนรับสู่แผนกวิชาคอมพิวเตอร์', 'สร้างนักพัฒนาซอฟต์แวร์และผู้เชี่ยวชาญเทคโนโลยีดิจิทัลยุคใหม่', 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1200&q=80', '/curriculum', 1),
(2, 'เปิดรับสมัครนักศึกษาใหม่ ปวช. / ปวส.', 'เรียนรู้จากการลงมือปฏิบัติจริงในห้องปฏิบัติการคอมพิวเตอร์ที่ทันสมัย', 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=1200&q=80', '/news', 2)
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO activities (id, title, description, activity_date, cover_url) VALUES
(1, 'ค่ายพัฒนาทักษะการเขียนโปรแกรมและ Hackathon 2026', 'กิจกรรมฝึกพัฒนาเว็บแอปพลิเคชันและแข่งขันสร้างต้นแบบนวัตกรรมภายใน 24 ชั่วโมง', '2026-11-15', 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=800&q=80'),
(2, 'ศึกษาดูงานศูนย์ข้อมูลและบริษัทซอฟต์แวร์ชั้นนำ', 'พานักศึกษา ปวส. เข้าเยี่ยมชมการทำงานจริงของทีมวิศวกรซอฟต์แวร์และ Data Center', '2026-10-20', 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&q=80')
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO activity_images (id, activity_id, image_url, caption) VALUES
(1, 1, 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=800&q=80', 'บรรยากาศการระดมสมองทีมนักศึกษา'),
(2, 1, 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80', 'การนำเสนอผลงานรอบชิงชนะเลิศ'),
(3, 2, 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&q=80', 'เยี่ยมชมห้อง Server และ Data Center')
ON DUPLICATE KEY UPDATE image_url = VALUES(image_url);

INSERT INTO contact_info (id, address, phone, email, map_embed_url, other_channels) VALUES
(1, 'อาคารเทคโนโลยีสารสนเทศ ชั้น 2 วิทยาลัยเทคนิคตัวอย่าง 123 ถ.พหลโยธิน กรุงเทพฯ 10900', '02-123-4567', 'computer@college.ac.th', 'https://www.google.com/maps?q=Bangkok&output=embed', 'Facebook: แผนกวิชาคอมพิวเตอร์ | Line OA: @compdept')
ON DUPLICATE KEY UPDATE phone = VALUES(phone);

INSERT INTO faqs (id, category, question, answer, display_order) VALUES
(1, 'การสมัครเรียน', 'สามารถสมัครเรียนระดับ ปวช. และ ปวส. ได้ในช่วงเวลาใด?', 'เปิดรับสมัครรอบโควตาตั้งแต่เดือนพฤศจิกายน–มกราคม และรอบปกติเดือนกุมภาพันธ์–เมษายนของทุกปี', 1),
(2, 'หลักสูตร', 'หลักสูตรเทคโนโลยีสารสนเทศเน้นเรียนด้านใดเป็นหลัก?', 'เน้นการเขียนโปรแกรม พัฒนาเว็บไซต์ ระบบฐานข้อมูล เครือข่ายคอมพิวเตอร์ และโครงงานนวัตกรรมซอฟต์แวร์', 2),
(3, 'การเรียน', 'นักศึกษาต้องมีคอมพิวเตอร์โน้ตบุ๊กส่วนตัวหรือไม่?', 'แผนกมีห้องปฏิบัติการคอมพิวเตอร์ให้นักศึกษาใช้งานครบทุกคน แต่หากมีโน้ตบุ๊กส่วนตัวจะช่วยให้ฝึกทบทวนนอกเวลาได้สะดวกขึ้น', 3)
ON DUPLICATE KEY UPDATE question = VALUES(question);
