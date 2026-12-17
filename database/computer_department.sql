-- ============================================================================
-- ฐานข้อมูล: computer_department (11 ตารางหลัก)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS computer_department
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE computer_department;

-- 1. admins
CREATE TABLE IF NOT EXISTS admins (
    admin_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    role VARCHAR(40) NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. teachers
CREATE TABLE IF NOT EXISTS teachers (
    teacher_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    position VARCHAR(120) NOT NULL,
    specialty VARCHAR(255) DEFAULT '',
    education VARCHAR(200) DEFAULT '',
    biography TEXT DEFAULT NULL,
    image VARCHAR(255) DEFAULT '',
    email VARCHAR(120) DEFAULT '',
    phone VARCHAR(40) DEFAULT '',
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. curriculum
CREATE TABLE IF NOT EXISTS curriculum (
    curriculum_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    curriculum_name VARCHAR(180) NOT NULL,
    education_level VARCHAR(60) NOT NULL,
    description TEXT NOT NULL,
    duration VARCHAR(60) NOT NULL,
    admission_info TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. categories
CREATE TABLE IF NOT EXISTS categories (
    category_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. news (FK -> categories.category_id, admins.admin_id)
CREATE TABLE IF NOT EXISTS news (
    news_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content LONGTEXT NOT NULL,
    image VARCHAR(255) DEFAULT '',
    author_id INT UNSIGNED NULL,
    status ENUM('published', 'draft') NOT NULL DEFAULT 'published',
    published_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_news_category
        FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_news_author
        FOREIGN KEY (author_id) REFERENCES admins(admin_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. gallery
CREATE TABLE IF NOT EXISTS gallery (
    gallery_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    cover_image VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. gallery_images (FK -> gallery.gallery_id)
CREATE TABLE IF NOT EXISTS gallery_images (
    image_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    gallery_id INT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    caption VARCHAR(200) DEFAULT '',
    CONSTRAINT fk_gallery_images_gallery
        FOREIGN KEY (gallery_id) REFERENCES gallery(gallery_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. banners
CREATE TABLE IF NOT EXISTS banners (
    banner_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    image VARCHAR(255) NOT NULL,
    link VARCHAR(255) DEFAULT '',
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. faqs
CREATE TABLE IF NOT EXISTS faqs (
    faq_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question VARCHAR(255) NOT NULL,
    answer TEXT NOT NULL,
    sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. contacts
CREATE TABLE IF NOT EXISTS contacts (
    contact_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    address TEXT NOT NULL,
    phone VARCHAR(60) NOT NULL,
    email VARCHAR(120) NOT NULL,
    facebook VARCHAR(255) DEFAULT '',
    line VARCHAR(120) DEFAULT '',
    map_url TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. department_info
CREATE TABLE IF NOT EXISTS department_info (
    department_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(180) NOT NULL,
    history TEXT NOT NULL,
    vision TEXT NOT NULL,
    mission TEXT NOT NULL,
    philosophy TEXT NOT NULL,
    logo VARCHAR(255) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Seed Data (Default Admin: username = "admin", password = "password")
-- ============================================================================
INSERT INTO admins (admin_id, username, password, full_name, role) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ผู้ดูแลระบบ แผนกวิชาคอมพิวเตอร์ วิทยาลัยเทคนิคนางรอง', 'Super Admin')
ON DUPLICATE KEY UPDATE username = VALUES(username);

INSERT INTO department_info (department_id, department_name, history, vision, mission, philosophy, logo) VALUES
(1, 'แผนกวิชาคอมพิวเตอร์ วิทยาลัยเทคนิคนางรอง',
 'แผนกวิชาคอมพิวเตอร์ก่อตั้งขึ้นเพื่อพัฒนากำลังคนด้านเทคโนโลยีสารสนเทศและคอมพิวเตอร์อย่างครบวงจร ทั้งภาคทฤษฎีและภาคปฏิบัติในห้องปฏิบัติการที่ทันสมัย มีความร่วมมือกับสถานประกอบการชั้นนำเพื่อให้นักศึกษาพร้อมทำงานจริงทันทีหลังสำเร็จการศึกษา',
 'เป็นผู้นำในการผลิตกำลังคนด้านเทคโนโลยีดิจิทัลและนวัตกรรมซอฟต์แวร์ที่มีคุณภาพ มีคุณธรรม และพร้อมแข่งขันในระดับสากล',
 '1. จัดการเรียนการสอนที่ทันสมัยสอดคล้องกับอุตสาหกรรมไอที\n2. ส่งเสริมโครงงานและทักษะวิชาชีพ\n3. พัฒนาห้องปฏิบัติการและคณาจารย์อย่างต่อเนื่อง\n4. บริการวิชาการด้านไอทีแก่ชุมชนและสถานประกอบการ',
 'ความรู้คู่คุณธรรม นำเทคโนโลยีสร้างสรรค์สังคม',
 'assets/images/logo.png')
ON DUPLICATE KEY UPDATE department_name = VALUES(department_name);

INSERT INTO categories (category_id, category_name, description) VALUES
(1, 'ข่าวประกาศ', 'ประกาศสำคัญจากแผนกวิชาคอมพิวเตอร์'),
(2, 'ข่าวกิจกรรม', 'กิจกรรม โครงการ และการอบรมเชิงปฏิบัติการ'),
(3, 'ข่าวรับสมัครนักเรียน', 'กำหนดการรับสมัครนักศึกษาใหม่ ปวช. และ ปวส.'),
(4, 'ข่าวสารจากแผนก', 'ผลงานนักศึกษา รางวัล และข่าวสารทั่วไป')
ON DUPLICATE KEY UPDATE category_name = VALUES(category_name);

INSERT INTO teachers (teacher_id, full_name, position, specialty, education, biography, image, email, phone) VALUES
(1, 'อ.ดร.สมชาย ใจดี', 'หัวหน้าแผนกวิชาคอมพิวเตอร์', 'วิศวกรรมซอฟต์แวร์, ระบบฐานข้อมูล และ Cloud Computing', 'ปร.ด. วิทยาการคอมพิวเตอร์', 'ผู้เชี่ยวชาญด้านวิศวกรรมซอฟต์แวร์ ระบบฐานข้อมูล และ Cloud Computing ประสบการณ์สอนกว่า 15 ปี', 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80', 'somchai@compdept.ac.th', '02-123-4567 ต่อ 101'),
(2, 'อ.วิภาวรรณ ศรีสุข', 'รองหัวหน้าแผนก / อาจารย์ประจำ', 'การพัฒนาเว็บแอปพลิเคชัน (PHP, MySQL, JS) และ UI/UX Design', 'วท.ม. เทคโนโลยีสารสนเทศ', 'เชี่ยวชาญการพัฒนาเว็บแอปพลิเคชัน PHP, MySQL, JavaScript และ UI/UX Design', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&q=80', 'wipawan@compdept.ac.th', '02-123-4567 ต่อ 102'),
(3, 'อ.กิตติพงษ์ รักเรียน', 'อาจารย์ประจำสาขาเครือข่าย', 'ระบบเครือข่ายคอมพิวเตอร์, Linux Server และ Cybersecurity', 'วศ.ม. วิศวกรรมคอมพิวเตอร์', 'อาจารย์ที่ปรึกษาชมรมเครือข่ายและความปลอดภัยไซเบอร์ Linux Server และ Cisco Networking', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80', 'kittipong@compdept.ac.th', '02-123-4567 ต่อ 103'),
(4, 'อ.ณัฐธิดา วงศ์คำ', 'อาจารย์ประจำสาขาฐานข้อมูล', 'การออกแบบฐานข้อมูล, Data Analytics และ Business Intelligence', 'วท.ม. วิทยาการข้อมูล', 'เชี่ยวชาญการออกแบบฐานข้อมูลเชิงสัมพันธ์ Data Analytics และ Business Intelligence', 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&q=80', 'natthida@compdept.ac.th', '02-123-4567 ต่อ 104'),
(5, 'อ.ธนากร มั่นคง', 'อาจารย์ประจำสาขา IoT', 'ระบบสมองกลฝังตัว, IoT และ Microcontrollers', 'วศ.ม. วิศวกรรมไฟฟ้าและคอมพิวเตอร์', 'ผู้ดูแลห้องปฏิบัติการ IoT, Embedded Systems และ Microcontrollers', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&q=80', 'thanakorn@compdept.ac.th', '02-123-4567 ต่อ 105'),
(6, 'อ.ปิยะนุช แก้วใส', 'อาจารย์ประจำสาขามัลติมีเดีย', 'ออกแบบกราฟิก, 3D Animation และ Motion Graphics', 'ศศ.ม. คอมพิวเตอร์กราฟิก', 'ผู้สอนรายวิชาออกแบบกราฟิก 3D Animation และ Motion Graphics', 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&q=80', 'piyanuch@compdept.ac.th', '02-123-4567 ต่อ 106'),
(7, 'อ.ศุภชัย เจริญผล', 'อาจารย์ประจำสาขาซอฟต์แวร์', 'พัฒนาแอปพลิเคชันมือถือ (Flutter, Android) และ REST API', 'วท.ม. วิศวกรรมซอฟต์แวร์', 'เชี่ยวชาญการพัฒนา Mobile Application (Flutter & Android) และ API', 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=400&q=80', 'supachai@compdept.ac.th', '02-123-4567 ต่อ 107'),
(8, 'อ.อรวรรณ สุขใจ', 'อาจารย์ประจำสาขาคอมพิวเตอร์ธุรกิจ', 'ระบบสารสนเทศธุรกิจ, E-Commerce และ Digital Marketing', 'บธ.ม. ระบบสารสนเทศ', 'ผู้สอนระบบสารสนเทศเพื่อการจัดการ E-Commerce และ Digital Marketing', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&q=80', 'orawan@compdept.ac.th', '02-123-4567 ต่อ 108'),
(9, 'อ.ปฐมพงศ์ ภูมิใจ', 'อาจารย์ประจำสาขา AI', 'ปัญญาประดิษฐ์ (AI), Python และ Computer Vision', 'วท.ม. ปัญญาประดิษฐ์', 'วิจัยและสอนด้าน Machine Learning, Python Programming และ Computer Vision', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&q=80', 'pathompong@compdept.ac.th', '02-123-4567 ต่อ 109'),
(10, 'อ.กมลชนก ทองดี', 'อาจารย์ประจำและแนะแนวอาชีพ', 'Software Testing (QA) และ Agile Project Management', 'ค.อ.ม. คอมพิวเตอร์ศึกษา', 'ผู้รับผิดชอบงานฝึกประสบการณ์วิชาชีพ Software Testing และ Agile Project Management', 'https://images.unsplash.com/photo-1554151228-14d9def656e4?w=400&q=80', 'kamonchanok@compdept.ac.th', '02-123-4567 ต่อ 110')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), specialty = VALUES(specialty);

INSERT INTO curriculum (curriculum_id, curriculum_name, education_level, description, duration, admission_info) VALUES
(1, 'สาขาวิชาเทคโนโลยีสารสนเทศ (ปวช.)', 'ปวช.', 'มุ่งเน้นการสร้างพื้นฐานด้านคอมพิวเตอร์ การเขียนโปรแกรมเบื้องต้น การพัฒนาเว็บไซต์ด้วย HTML/CSS/PHP ระบบฐานข้อมูล และเครือข่ายคอมพิวเตอร์', '3 ปี', 'สำเร็จการศึกษาระดับมัธยมศึกษาตอนต้น (ม.3) หรือเทียบเท่า'),
(2, 'สาขาวิชาเทคโนโลยีสารสนเทศ (ปวส.)', 'ปวส.', 'เจาะลึกการพัฒนาเว็บแอปพลิเคชันเต็มรูปแบบ (Full-Stack PHP & MySQL) การจัดการฐานข้อมูลองค์กร ความมั่นคงปลอดภัยไซเบอร์ และโครงงานวิชาชีพ', '2 ปี', 'สำเร็จการศึกษาระดับ ปวช. หรือ ม.6 หรือเทียบเท่า'),
(3, 'สาขาวิชาเทคโนโลยีธุรกิจดิจิทัล (ปวช.)', 'ปวช.', 'ปูพื้นฐานด้านคอมพิวเตอร์ธุรกิจ การใช้งานโปรแกรมสำนักงานดิจิทัล การขายออนไลน์ E-Commerce กราฟิก และสื่อดิจิทัลสำหรับธุรกิจ', '3 ปี', 'สำเร็จการศึกษาระดับมัธยมศึกษาตอนต้น (ม.3) หรือเทียบเท่า'),
(4, 'สาขาวิชาเทคโนโลยีธุรกิจดิจิทัล (ปวส.)', 'ปวส.', 'ผสานความรู้ด้านเทคโนโลยีสารสนเทศและการบริหารธุรกิจดิจิทัล การวิเคราะห์ข้อมูล ระบบ ERP, Digital Marketing และ E-Commerce', '2 ปี', 'สำเร็จการศึกษาระดับ ปวช. หรือ ม.6 หรือเทียบเท่า')
ON DUPLICATE KEY UPDATE
    curriculum_name = VALUES(curriculum_name),
    education_level = VALUES(education_level),
    description = VALUES(description),
    duration = VALUES(duration),
    admission_info = VALUES(admission_info);

INSERT INTO news (news_id, category_id, title, slug, content, image, author_id, status, published_at) VALUES
(1, 3, 'เปิดรับสมัครนักศึกษาใหม่ แผนกวิชาคอมพิวเตอร์ ประจำปีการศึกษา 2569', 'open-admission-2569', '<p>แผนกวิชาคอมพิวเตอร์เปิดรับสมัครนักศึกษาใหม่ประจำปีการศึกษา 2569 ทั้งในระดับประกาศนียบัตรวิชาชีพ (ปวช.) และประกาศนียบัตรวิชาชีพชั้นสูง (ปวส.)</p><p>ผู้เรียนจะได้ฝึกปฏิบัติจริงในห้องปฏิบัติการคอมพิวเตอร์ความเร็วสูง ครบครันด้วยหลักสูตรการเขียนโปรแกรม เว็บแอปพลิเคชัน และระบบเครือข่าย</p>', 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80', 1, 'published', NOW()),
(2, 4, 'นักศึกษาแผนกคอมพิวเตอร์คว้ารางวัลชนะเลิศทักษะพัฒนาเว็บไซต์', 'web-skills-award-2026', '<p>ขอแสดงความยินดีกับทีมตัวแทนนักศึกษาแผนกวิชาคอมพิวเตอร์ ที่ได้รับรางวัลชนะเลิศอันดับ 1 การแข่งขันทักษะวิชาชีพ สาขาการพัฒนาเว็บไซต์และระบบฐานข้อมูล</p>', 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80', 1, 'published', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(3, 2, 'อบรมเชิงปฏิบัติการ Cybersecurity & Cloud Fundamentals', 'cybersecurity-workshop-2026', '<p>แผนกวิชาคอมพิวเตอร์ร่วมกับผู้เชี่ยวชาญภาคอุตสาหกรรม จัดกิจกรรมอบรมเชิงปฏิบัติการเสริมทักษะความปลอดภัยไซเบอร์และการใช้งาน Cloud ยุคใหม่</p>', 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800&q=80', 1, 'published', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(4, 1, 'ประกาศกำหนดการปฐมนิเทศนักศึกษาใหม่ ประจำปีการศึกษา 2569', 'orientation-2569', '<p>ขอให้นักศึกษาใหม่ทุกคนเข้าร่วมปฐมนิเทศ ณ หอประชุมใหญ่ เวลา 08.30 น. เป็นต้นไป</p>', 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800&q=80', 1, 'published', DATE_SUB(NOW(), INTERVAL 8 DAY))
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO gallery (gallery_id, title, description, event_date, cover_image) VALUES
(1, 'ค่ายพัฒนาทักษะการเขียนโปรแกรมและ Hackathon 2026', 'กิจกรรมฝึกพัฒนาเว็บแอปพลิเคชันและแข่งขันสร้างต้นแบบนวัตกรรมภายใน 24 ชั่วโมง', '2026-11-15', 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=800&q=80'),
(2, 'ศึกษาดูงานศูนย์ข้อมูลและบริษัทซอฟต์แวร์ชั้นนำ', 'พานักศึกษา ปวส. เข้าเยี่ยมชมการทำงานจริงของทีมวิศวกรซอฟต์แวร์และ Data Center', '2026-10-20', 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&q=80')
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO gallery_images (image_id, gallery_id, image_path, caption) VALUES
(1, 1, 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=800&q=80', 'บรรยากาศการระดมสมองทีมนักศึกษา'),
(2, 1, 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80', 'การนำเสนอผลงานรอบชิงชนะเลิศ'),
(3, 2, 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&q=80', 'เยี่ยมชมห้อง Server และ Data Center')
ON DUPLICATE KEY UPDATE image_path = VALUES(image_path);

INSERT INTO banners (banner_id, title, image, link, status, sort_order) VALUES
(1, 'ยินดีต้อนรับสู่แผนกวิชาคอมพิวเตอร์ วิทยาลัยเทคนิคนางรอง', 'assets/images/banner/main-banner.jpg', 'curriculum.php', 'active', 1),
(2, 'เปิดรับสมัครนักศึกษาใหม่ ปวช. / ปวส.', 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=1200&q=80', 'news.php', 'inactive', 2)
ON DUPLICATE KEY UPDATE title = VALUES(title), image = VALUES(image), status = VALUES(status);

INSERT INTO faqs (faq_id, question, answer, sort_order) VALUES
(1, 'สามารถสมัครเรียนระดับ ปวช. และ ปวส. ได้ในช่วงเวลาใด?', 'เปิดรับสมัครรอบโควตาตั้งแต่เดือนพฤศจิกายน–มกราคม และรอบปกติเดือนกุมภาพันธ์–เมษายนของทุกปี', 1),
(2, 'หลักสูตรเทคโนโลยีสารสนเทศเน้นเรียนด้านใดเป็นหลัก?', 'เน้นการเขียนโปรแกรม พัฒนาเว็บไซต์ด้วย PHP & MySQL ระบบฐานข้อมูล เครือข่ายคอมพิวเตอร์ และโครงงานนวัตกรรมซอฟต์แวร์', 2),
(3, 'นักศึกษาต้องมีคอมพิวเตอร์โน้ตบุ๊กส่วนตัวหรือไม่?', 'แผนกมีห้องปฏิบัติการคอมพิวเตอร์ให้นักศึกษาใช้งานครบทุกคน แต่หากมีโน้ตบุ๊กส่วนตัวจะช่วยให้ฝึกทบทวนนอกเวลาได้สะดวกขึ้น', 3)
ON DUPLICATE KEY UPDATE question = VALUES(question);

INSERT INTO contacts (contact_id, address, phone, email, facebook, line, map_url) VALUES
(1, 'แผนกวิชาคอมพิวเตอร์ วิทยาลัยเทคนิคนางรอง อ.นางรอง จ.บุรีรัมย์ 31110', '044-631-555', 'computer@nangrong.ac.th', 'https://www.facebook.com/profile.php?id=61576007542343&locale=th_TH', '@compdept', 'https://www.google.com/maps?q=Nangrong+Technical+College&output=embed')
ON DUPLICATE KEY UPDATE phone = VALUES(phone);
