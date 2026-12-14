const express = require('express');
const cookieParser = require('cookie-parser');
const db = require('../src/db');
const sec = require('../src/security');
const views = require('../src/views');

const app = express();
app.use(express.urlencoded({ extended: true }));
app.use(express.json());
app.use(cookieParser());

// Helper to fetch data from MySQL or DemoStore
async function getPublicData() {
    const newsRows = await db.query(
        'SELECT n.*, a.full_name AS author_name FROM news n LEFT JOIN admins a ON n.author_id = a.id WHERE n.is_published = 1 ORDER BY n.published_at DESC'
    );
    const teacherRows = await db.query('SELECT * FROM teachers ORDER BY display_order ASC, id ASC');
    const currRows = await db.query(
        'SELECT c.*, t.full_name AS coordinator_name FROM curriculum c LEFT JOIN teachers t ON c.coordinator_id = t.id ORDER BY c.id ASC'
    );

    if (newsRows && teacherRows && currRows) {
        return { news: newsRows, teachers: teacherRows, curriculum: currRows, isDemo: false };
    }

    const teachersMap = Object.fromEntries(db.demoStore.teachers.map(t => [t.id, t.full_name]));
    return {
        news: db.demoStore.news.filter(n => n.is_published === 1).map(n => ({ ...n, author_name: 'ผู้ดูแลระบบ แผนกวิชาคอมพิวเตอร์' })),
        teachers: db.demoStore.teachers,
        curriculum: db.demoStore.curriculum.map(c => ({ ...c, coordinator_name: teachersMap[c.coordinator_id] || 'คณาจารย์ประจำแผนก' })),
        isDemo: true,
    };
}

// Public Routes (supporting both clean URLs and .php aliases)
app.get(['/', '/index.php'], async (req, res) => {
    const data = await getPublicData();
    res.send(views.renderHome({
        latestNews: data.news.slice(0, 3),
        curriculums: data.curriculum.slice(0, 3),
        stats: { curriculum: data.curriculum.length, teachers: data.teachers.length, news: data.news.length },
        isDemo: data.isDemo,
    }));
});

app.get(['/about', '/about.php'], async (req, res) => {
    const data = await getPublicData();
    res.send(views.renderAbout({ isDemo: data.isDemo }));
});

app.get(['/curriculum', '/curriculum.php'], async (req, res) => {
    const data = await getPublicData();
    res.send(views.renderCurriculum({ curriculums: data.curriculum, isDemo: data.isDemo }));
});

app.get(['/teachers', '/teachers.php'], async (req, res) => {
    const data = await getPublicData();
    res.send(views.renderTeachers({ teachers: data.teachers, isDemo: data.isDemo }));
});

app.get(['/news', '/news.php'], async (req, res) => {
    const data = await getPublicData();
    const search = String(req.query.q || '').trim();
    const category = String(req.query.category || '').trim();
    const categories = [...new Set(data.news.map(n => n.category))];
    let list = data.news;
    if (search) {
        const q = search.toLowerCase();
        list = list.filter(n => n.title.toLowerCase().includes(q) || n.summary.toLowerCase().includes(q));
    }
    if (category) {
        list = list.filter(n => n.category === category);
    }
    res.send(views.renderNews({ newsList: list, categories, search, category, isDemo: data.isDemo }));
});

app.get(['/news-detail', '/news_detail.php'], async (req, res) => {
    const id = Number(req.query.id || 0);
    const data = await getPublicData();
    const news = data.news.find(n => Number(n.id) === id) || null;
    if (news && !data.isDemo) {
        await db.query('UPDATE news SET views = views + 1 WHERE id = ?', [id]);
        news.views = Number(news.views) + 1;
    }
    res.send(views.renderNewsDetail({ news, isDemo: data.isDemo }));
});

app.get(['/contact', '/contact.php'], async (req, res) => {
    const data = await getPublicData();
    res.send(views.renderContact({ msg: req.query.msg, type: req.query.type, isDemo: data.isDemo }));
});

app.post(['/contact', '/backend/contact_submit.php'], async (req, res) => {
    const { sender_name = '', sender_email = '', phone = '', subject = '', message = '' } = req.body || {};
    if (!sender_name.trim() || !sender_email.includes('@') || !subject.trim() || !message.trim()) {
        return res.redirect('/contact?type=danger&msg=' + encodeURIComponent('กรุณากรอกข้อมูลที่จำเป็นให้ครบถ้วน'));
    }
    const inserted = await db.query(
        'INSERT INTO contacts (sender_name, sender_email, phone, subject, message) VALUES (?, ?, ?, ?, ?)',
        [sender_name.trim(), sender_email.trim(), phone.trim(), subject.trim(), message.trim()]
    );
    if (!inserted) {
        db.demoStore.contacts.unshift({
            id: Date.now(), sender_name: sender_name.trim(), sender_email: sender_email.trim(),
            phone: phone.trim(), subject: subject.trim(), message: message.trim(), is_read: 0, created_at: new Date().toISOString(),
        });
    }
    res.redirect('/contact?type=success&msg=' + encodeURIComponent('ส่งข้อความเรียบร้อยแล้ว เจ้าหน้าที่จะติดต่อกลับโดยเร็วที่สุด'));
});

// Admin Auth
app.get(['/admin/login', '/admin/login.php'], (req, res) => {
    if (sec.getAdminFromReq(req)) return res.redirect('/admin');
    res.send(views.renderAdminLogin({ msg: req.query.msg, error: '' }));
});

app.post(['/admin/login', '/admin/login.php'], async (req, res) => {
    const username = String(req.body.username || '').trim();
    const password = String(req.body.password || '');
    const rows = await db.query('SELECT id, username, password_hash, full_name FROM admins WHERE username = ? LIMIT 1', [username]);
    const admin = rows ? rows[0] : db.demoStore.admins.find(a => a.username === username);

    if (!admin || !sec.verifyPassword(password, admin.password_hash)) {
        return res.send(views.renderAdminLogin({ msg: '', error: 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง' }));
    }

    const token = sec.signSession({ id: admin.id, username: admin.username, full_name: admin.full_name });
    res.cookie(sec.SESSION_COOKIE, token, { httpOnly: true, sameSite: 'lax', path: '/' });
    res.redirect('/admin');
});

app.get(['/admin/logout', '/admin/logout.php'], (req, res) => {
    res.clearCookie(sec.SESSION_COOKIE, { path: '/' });
    res.redirect('/admin/login?msg=' + encodeURIComponent('ออกจากระบบเรียบร้อยแล้ว'));
});

// Admin Dashboard
app.get(['/admin', '/admin/index.php'], sec.requireAdmin, async (req, res) => {
    const data = await getPublicData();
    const contactsRows = await db.query('SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5');
    const contacts = contactsRows || db.demoStore.contacts.slice(0, 5);
    const unread = contacts.filter(c => Number(c.is_read) === 0).length;

    const content = `
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3"><div class="card admin-stat-card p-3 border-start border-4 border-primary"><div class="small text-muted">ข่าวประชาสัมพันธ์</div><div class="fs-2 fw-bold text-primary">${data.news.length}</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card admin-stat-card p-3 border-start border-4 border-warning"><div class="small text-muted">บุคลากรและครู</div><div class="fs-2 fw-bold text-dark">${data.teachers.length}</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card admin-stat-card p-3 border-start border-4 border-info"><div class="small text-muted">หลักสูตร</div><div class="fs-2 fw-bold text-info">${data.curriculum.length}</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card admin-stat-card p-3 border-start border-4 border-danger"><div class="small text-muted">ข้อความใหม่</div><div class="fs-2 fw-bold text-danger">${unread}</div></div></div>
</div>
<div class="cd-card p-4"><h5 class="fw-bold mb-3">ข่าวประชาสัมพันธ์ล่าสุด</h5>
    <div class="table-responsive"><table class="table table-hover small mb-0"><thead><tr><th>หัวข้อ</th><th>หมวดหมู่</th><th>วันที่</th></tr></thead><tbody>
        ${data.news.slice(0, 5).map(n => `<tr><td>${views.e(n.title)}</td><td><span class="badge cd-badge-category">${views.e(n.category)}</span></td><td>${views.formatDateTh(n.published_at)}</td></tr>`).join('')}
    </tbody></table></div>
</div>`;
    res.send(views.adminLayout({ title: 'Dashboard ภาพรวมระบบ', activePath: '/admin', admin: req.admin, msg: req.query.msg, type: req.query.type, content }));
});

// Admin News CRUD
app.get(['/admin/news', '/admin/news.php'], sec.requireAdmin, async (req, res) => {
    const rows = await db.query('SELECT * FROM news ORDER BY published_at DESC');
    const list = rows || db.demoStore.news;
    const content = `
<div class="row g-4">
    <div class="col-lg-5"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">เพิ่มข่าวใหม่</h5>
        <form action="/admin/news" method="POST" class="needs-validation" novalidate>
            <input type="hidden" name="action" value="create">
            <div class="mb-3"><label class="form-label fw-semibold">หัวข้อข่าว *</label><input type="text" name="title" class="form-control" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">หมวดหมู่</label><select name="category" class="form-select"><option>ประชาสัมพันธ์</option><option>กิจกรรม</option><option>ผลงานนักศึกษา</option></select></div>
            <div class="mb-3"><label class="form-label fw-semibold">สรุปย่อ *</label><textarea name="summary" rows="2" class="form-control" required></textarea></div>
            <div class="mb-3"><label class="form-label fw-semibold">เนื้อหา *</label><textarea name="content" rows="4" class="form-control" required></textarea></div>
            <div class="mb-3"><label class="form-label fw-semibold">URL รูปภาพ</label><input type="url" name="image_url" class="form-control" placeholder="https://..."></div>
            <button type="submit" class="btn btn-cd-primary">เพิ่มข่าว</button>
        </form>
    </div></div>
    <div class="col-lg-7"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">รายการข่าว (${list.length})</h5>
        <div class="table-responsive"><table class="table table-hover small align-middle"><thead><tr><th>ข่าว</th><th>หมวดหมู่</th><th class="text-end">ลบ</th></tr></thead><tbody>
            ${list.map(n => `<tr><td><div class="fw-semibold">${views.e(n.title)}</div><div class="text-muted">${views.formatDateTh(n.published_at)}</div></td><td><span class="badge cd-badge-category">${views.e(n.category)}</span></td><td class="text-end"><form action="/admin/news" method="POST"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="${Number(n.id)}"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>`).join('')}
        </tbody></table></div>
    </div></div>
</div>`;
    res.send(views.adminLayout({ title: 'จัดการข่าวประชาสัมพันธ์', activePath: '/admin/news', admin: req.admin, msg: req.query.msg, type: req.query.type, content }));
});

app.post(['/admin/news', '/backend/news_handler.php'], sec.requireAdmin, async (req, res) => {
    const { action, id, title = '', category = 'ประชาสัมพันธ์', summary = '', content = '', image_url = '' } = req.body || {};
    if (action === 'delete' && id) {
        const ok = await db.query('DELETE FROM news WHERE id = ?', [Number(id)]);
        if (!ok) db.demoStore.news = db.demoStore.news.filter(n => Number(n.id) !== Number(id));
        return res.redirect('/admin/news?type=success&msg=' + encodeURIComponent('ลบข่าวเรียบร้อยแล้ว'));
    }
    if (action === 'create' && title.trim()) {
        const slug = `${sec.makeSlug(title)}-${Date.now().toString().slice(-4)}`;
        const ok = await db.query(
            'INSERT INTO news (title, slug, category, summary, content, image_url, is_published, author_id, published_at) VALUES (?, ?, ?, ?, ?, ?, 1, ?, NOW())',
            [title.trim(), slug, category, summary.trim(), content.trim(), image_url.trim(), req.admin.id]
        );
        if (!ok) {
            db.demoStore.news.unshift({ id: Date.now(), title: title.trim(), slug, category, summary: summary.trim(), content: content.trim(), image_url: image_url.trim(), is_published: 1, views: 0, published_at: new Date().toISOString() });
        }
        return res.redirect('/admin/news?type=success&msg=' + encodeURIComponent('เพิ่มข่าวเรียบร้อยแล้ว'));
    }
    res.redirect('/admin/news');
});

// Admin Teachers, Curriculum, Contacts
app.get(['/admin/teachers', '/admin/teachers.php'], sec.requireAdmin, async (req, res) => {
    const rows = await db.query('SELECT * FROM teachers ORDER BY display_order ASC, id ASC');
    const list = rows || db.demoStore.teachers;
    const content = `
<div class="row g-4">
    <div class="col-lg-5"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">เพิ่มครูผู้สอน</h5>
        <form action="/admin/teachers" method="POST">
            <input type="hidden" name="action" value="create">
            <div class="mb-3"><label class="form-label fw-semibold">ชื่อ-นามสกุล *</label><input type="text" name="full_name" class="form-control" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">ตำแหน่ง *</label><input type="text" name="position" class="form-control" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">ความเชี่ยวชาญ *</label><input type="text" name="specialty" class="form-control" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">URL รูปภาพ</label><input type="url" name="photo_url" class="form-control"></div>
            <button type="submit" class="btn btn-cd-primary">เพิ่มข้อมูล</button>
        </form>
    </div></div>
    <div class="col-lg-7"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">รายชื่อบุคลากร (${list.length})</h5>
        <table class="table table-hover small"><thead><tr><th>ชื่อ</th><th>ตำแหน่ง</th><th class="text-end">ลบ</th></tr></thead><tbody>
            ${list.map(t => `<tr><td>${views.e(t.full_name)}</td><td>${views.e(t.position)}</td><td class="text-end"><form action="/admin/teachers" method="POST"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="${Number(t.id)}"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>`).join('')}
        </tbody></table>
    </div></div>
</div>`;
    res.send(views.adminLayout({ title: 'จัดการข้อมูลครูผู้สอน', activePath: '/admin/teachers', admin: req.admin, msg: req.query.msg, type: req.query.type, content }));
});

app.post(['/admin/teachers', '/backend/teacher_handler.php'], sec.requireAdmin, async (req, res) => {
    const { action, id, full_name = '', position = '', specialty = '', photo_url = '' } = req.body || {};
    if (action === 'delete' && id) {
        const ok = await db.query('DELETE FROM teachers WHERE id = ?', [Number(id)]);
        if (!ok) db.demoStore.teachers = db.demoStore.teachers.filter(t => Number(t.id) !== Number(id));
        return res.redirect('/admin/teachers?type=success&msg=' + encodeURIComponent('ลบข้อมูลเรียบร้อยแล้ว'));
    }
    if (action === 'create' && full_name.trim()) {
        const ok = await db.query('INSERT INTO teachers (full_name, position, specialty, photo_url) VALUES (?, ?, ?, ?)', [full_name.trim(), position.trim(), specialty.trim(), photo_url.trim()]);
        if (!ok) db.demoStore.teachers.push({ id: Date.now(), full_name: full_name.trim(), position: position.trim(), specialty: specialty.trim(), photo_url: photo_url.trim() });
        return res.redirect('/admin/teachers?type=success&msg=' + encodeURIComponent('เพิ่มข้อมูลเรียบร้อยแล้ว'));
    }
    res.redirect('/admin/teachers');
});

app.get(['/admin/curriculum', '/admin/curriculum.php'], sec.requireAdmin, async (req, res) => {
    const rows = await db.query('SELECT * FROM curriculum ORDER BY id ASC');
    const list = rows || db.demoStore.curriculum;
    const content = `
<div class="row g-4">
    <div class="col-lg-5"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">เพิ่มหลักสูตร</h5>
        <form action="/admin/curriculum" method="POST">
            <input type="hidden" name="action" value="create">
            <div class="mb-3"><label class="form-label fw-semibold">รหัสหลักสูตร *</label><input type="text" name="code" class="form-control" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">ชื่อหลักสูตร *</label><input type="text" name="title" class="form-control" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">ระดับ *</label><select name="level" class="form-select"><option>ปวช.</option><option>ปวส.</option></select></div>
            <div class="mb-3"><label class="form-label fw-semibold">ระยะเวลา *</label><input type="text" name="duration" class="form-control" value="2 ปี" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">คำอธิบาย *</label><textarea name="description" rows="3" class="form-control" required></textarea></div>
            <button type="submit" class="btn btn-cd-primary">เพิ่มหลักสูตร</button>
        </form>
    </div></div>
    <div class="col-lg-7"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">รายการหลักสูตร (${list.length})</h5>
        <table class="table table-hover small"><thead><tr><th>รหัส</th><th>ชื่อหลักสูตร</th><th class="text-end">ลบ</th></tr></thead><tbody>
            ${list.map(c => `<tr><td><span class="badge bg-warning text-dark">${views.e(c.code)}</span></td><td>${views.e(c.title)}</td><td class="text-end"><form action="/admin/curriculum" method="POST"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="${Number(c.id)}"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>`).join('')}
        </tbody></table>
    </div></div>
</div>`;
    res.send(views.adminLayout({ title: 'จัดการข้อมูลหลักสูตร', activePath: '/admin/curriculum', admin: req.admin, msg: req.query.msg, type: req.query.type, content }));
});

app.post(['/admin/curriculum', '/backend/curriculum_handler.php'], sec.requireAdmin, async (req, res) => {
    const { action, id, code = '', title = '', level = 'ปวส.', duration = '2 ปี', description = '' } = req.body || {};
    if (action === 'delete' && id) {
        const ok = await db.query('DELETE FROM curriculum WHERE id = ?', [Number(id)]);
        if (!ok) db.demoStore.curriculum = db.demoStore.curriculum.filter(c => Number(c.id) !== Number(id));
        return res.redirect('/admin/curriculum?type=success&msg=' + encodeURIComponent('ลบหลักสูตรเรียบร้อยแล้ว'));
    }
    if (action === 'create' && title.trim()) {
        const ok = await db.query('INSERT INTO curriculum (code, title, level, duration, description, subjects_summary) VALUES (?, ?, ?, ?, ?, "")', [code.trim(), title.trim(), level, duration, description.trim()]);
        if (!ok) db.demoStore.curriculum.push({ id: Date.now(), code: code.trim(), title: title.trim(), level, duration, description: description.trim(), subjects_summary: '' });
        return res.redirect('/admin/curriculum?type=success&msg=' + encodeURIComponent('เพิ่มหลักสูตรเรียบร้อยแล้ว'));
    }
    res.redirect('/admin/curriculum');
});

app.get(['/admin/contacts', '/admin/contacts.php'], sec.requireAdmin, async (req, res) => {
    const rows = await db.query('SELECT * FROM contacts ORDER BY created_at DESC');
    const list = rows || db.demoStore.contacts;
    const content = `
<div class="cd-card p-4"><div class="table-responsive"><table class="table table-hover small align-middle">
<thead><tr><th>ผู้ส่ง</th><th>หัวข้อ / ข้อความ</th><th>วันที่</th></tr></thead><tbody>
${list.length === 0 ? '<tr><td colspan="3" class="text-center text-muted py-4">ยังไม่มีข้อความติดต่อ</td></tr>' : list.map(c => `<tr><td><strong>${views.e(c.sender_name)}</strong><div class="text-muted">${views.e(c.sender_email)}</div></td><td><strong>${views.e(c.subject)}</strong><div class="text-muted">${views.e(c.message)}</div></td><td>${views.formatDateTh(c.created_at)}</td></tr>`).join('')}
</tbody></table></div></div>`;
    res.send(views.adminLayout({ title: 'ข้อความติดต่อจากผู้เยี่ยมชม', activePath: '/admin/contacts', admin: req.admin, msg: req.query.msg, type: req.query.type, content }));
});

module.exports = app;
