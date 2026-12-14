-- ============================================================================
-- Computer Department Public Relations Website - MySQL Schema & Seed Data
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
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Teachers Table
CREATE TABLE IF NOT EXISTS teachers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    position VARCHAR(120) NOT NULL,
    specialty VARCHAR(200) NOT NULL,
    education VARCHAR(200) DEFAULT '',
    email VARCHAR(120) DEFAULT '',
    phone VARCHAR(30) DEFAULT '',
    photo_url VARCHAR(255) DEFAULT '',
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Curriculum Table (FK -> teachers.id)
CREATE TABLE IF NOT EXISTS curriculum (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL,
    title VARCHAR(180) NOT NULL,
    level VARCHAR(60) NOT NULL,
    duration VARCHAR(60) NOT NULL,
    description TEXT NOT NULL,
    subjects_summary TEXT NOT NULL,
    coordinator_id INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_curriculum_coordinator
        FOREIGN KEY (coordinator_id) REFERENCES teachers(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. News Table (FK -> admins.id)
CREATE TABLE IF NOT EXISTS news (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    category VARCHAR(80) NOT NULL DEFAULT 'ประชาสัมพันธ์',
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
        ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_news_published (is_published, published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Contacts Table (FK -> admins.id)
CREATE TABLE IF NOT EXISTS contacts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(120) NOT NULL,
    sender_email VARCHAR(120) NOT NULL,
    phone VARCHAR(30) DEFAULT '',
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    handled_by INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_contacts_admin
        FOREIGN KEY (handled_by) REFERENCES admins(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Seed Data
-- Default Admin: username = "admin", password = "password"
-- ============================================================================
INSERT INTO admins (username, password_hash, full_name, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ผู้ดูแลระบบ แผนกวิชาคอมพิวเตอร์', 'admin@compdept.ac.th')
ON DUPLICATE KEY UPDATE username = VALUES(username);

INSERT INTO teachers (id, full_name, position, specialty, education, email, phone, photo_url, display_order) VALUES
(1, 'อ.ดร.สมชาย ใจดี', 'หัวหน้าแผนกวิชาคอมพิวเตอร์', 'วิศวกรรมซอฟต์แวร์, ระบบฐานข้อมูล และ Cloud Computing', 'ปร.ด. วิทยาการคอมพิวเตอร์', 'somchai@compdept.ac.th', '02-123-4567 ต่อ 101', 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80', 1),
(2, 'อ.วิภาวรรณ ศรีสุข', 'อาจารย์ประจำสาขาเทคโนโลยีสารสนเทศ', 'การพัฒนาเว็บแอปพลิเคชัน, UI/UX Design และ PHP/MySQL', 'วท.ม. เทคโนโลยีสารสนเทศ', 'wipawan@compdept.ac.th', '02-123-4567 ต่อ 102', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&q=80', 2),
(3, 'อ.กิตติพงษ์ รักเรียน', 'อาจารย์ประจำสาขาเครือข่ายและความปลอดภัย', 'Network Administration, Cybersecurity และ IoT', 'วศ.ม. วิศวกรรมคอมพิวเตอร์', 'kittipong@compdept.ac.th', '02-123-4567 ต่อ 103', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80', 3)
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

INSERT INTO curriculum (id, code, title, level, duration, description, subjects_summary, coordinator_id) VALUES
(1, 'IT-VC-2567', 'สาขาวิชาเทคโนโลยีสารสนเทศ (ปวช.)', 'ปวช.', '3 ปี', 'มุ่งเน้นการสร้างพื้นฐานด้านคอมพิวเตอร์ การเขียนโปรแกรมเบื้องต้น การพัฒนาเว็บไซต์ และระบบเครือข่ายพื้นฐาน เพื่อพร้อมต่อยอดสู่ระดับสูงและตลาดแรงงานดิจิทัล', 'การเขียนโปรแกรมเบื้องต้น, การพัฒนาเว็บด้วย HTML/CSS/PHP, ระบบฐานข้อมูลเบื้องต้น, เครือข่ายคอมพิวเตอร์, กราฟิกและมัลติมีเดีย', 2),
(2, 'IT-HVC-2567', 'สาขาวิชาเทคโนโลยีสารสนเทศ (ปวส.)', 'ปวส.', '2 ปี', 'เจาะลึกการพัฒนาเว็บแอปพลิเคชันเต็มรูปแบบ การจัดการฐานข้อมูลระดับองค์กร ความมั่นคงปลอดภัยไซเบอร์ และโครงงานนวัตกรรมซอฟต์แวร์ร่วมกับสถานประกอบการ', 'Full-Stack Web Development (PHP & MySQL), Network Security & Linux Server, Mobile App Development, IoT & Embedded Systems, โครงงานวิชาชีพ', 1),
(3, 'CS-HVC-2567', 'สาขาวิชาคอมพิวเตอร์ธุรกิจและดิจิทัล (ปวส.)', 'ปวส.', '2 ปี', 'ผสานความรู้ด้านเทคโนโลยีสารสนเทศและการบริหารธุรกิจดิจิทัล การวิเคราะห์ข้อมูล และระบบสารสนเทศเพื่อการจัดการ', 'ระบบสารสนเทศเพื่อการจัดการ, E-Commerce & Digital Marketing, การวิเคราะห์ข้อมูลธุรกิจ, การจัดการโครงการไอที', 3)
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO news (id, title, slug, category, summary, content, image_url, is_published, views, author_id, published_at) VALUES
(1, 'เปิดรับสมัครนักศึกษาใหม่ แผนกวิชาคอมพิวเตอร์ ประจำปีการศึกษา 2569', 'open-admission-2569', 'ประชาสัมพันธ์', 'แผนกวิชาคอมพิวเตอร์เปิดรับสมัครนักศึกษาระดับ ปวช. และ ปวส. สาขาเทคโนโลยีสารสนเทศ พร้อมทุนการศึกษาและห้องปฏิบัติการทันสมัย', '<p>แผนกวิชาคอมพิวเตอร์เปิดรับสมัครนักศึกษาใหม่ประจำปีการศึกษา 2569 ทั้งในระดับประกาศนียบัตรวิชาชีพ (ปวช.) และประกาศนียบัตรวิชาชีพชั้นสูง (ปวส.)</p><p>ผู้เรียนจะได้ฝึกปฏิบัติจริงในห้องปฏิบัติการคอมพิวเตอร์ความเร็วสูง ครบครันด้วยหลักสูตรการเขียนโปรแกรม เว็บแอปพลิเคชัน ระบบเครือข่าย และปัญญาประดิษฐ์เบื้องต้น</p>', 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80', 1, 142, 1, NOW()),
(2, 'นักศึกษาแผนกคอมพิวเตอร์คว้ารางวัลชนะเลิศการแข่งขันทักษะพัฒนาเว็บไซต์', 'web-skills-award-2026', 'ผลงานนักศึกษา', 'ทีมนักศึกษาชั้น ปวส.2 คว้ารางวัลเหรียญทองระดับภาค จากผลงานระบบบริหารจัดการข้อมูลอัจฉริยะ', '<p>ขอแสดงความยินดีกับทีมตัวแทนนักศึกษาแผนกวิชาคอมพิวเตอร์ ที่ได้รับรางวัลชนะเลิศอันดับ 1 การแข่งขันทักษะวิชาชีพ สาขาการพัฒนาเว็บไซต์และระบบฐานข้อมูล</p><p>ผลงานโดดเด่นด้านการออกแบบ UI/UX ที่ใช้งานง่าย ความปลอดภัยของข้อมูลด้วย PDO Prepared Statements และการตอบสนองบนทุกอุปกรณ์</p>', 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80', 1, 98, 1, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(3, 'อบรมเชิงปฏิบัติการ Cybersecurity & Cloud Fundamentals สำหรับนักศึกษา', 'cybersecurity-workshop-2026', 'กิจกรรม', 'แผนกวิชาคอมพิวเตอร์จัดอบรมเชิงปฏิบัติการเสริมทักษะความปลอดภัยไซเบอร์และการใช้งาน Cloud ยุคใหม่', '<p>แผนกวิชาคอมพิวเตอร์ร่วมกับผู้เชี่ยวชาญภาคอุตสาหกรรม จัดกิจกรรมอบรมเชิงปฏิบัติการหัวข้อ Cybersecurity & Cloud Fundamentals ให้แก่นักศึกษาชั้นปีที่ 1 และ 2</p><p>เพื่อเตรียมความพร้อมก่อนออกฝึกประสบการณ์วิชาชีพในสถานประกอบการชั้นนำ</p>', 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800&q=80', 1, 76, 1, DATE_SUB(NOW(), INTERVAL 7 DAY))
ON DUPLICATE KEY UPDATE title = VALUES(title);
