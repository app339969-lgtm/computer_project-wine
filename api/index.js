const express = require('express');
const cookieParser = require('cookie-parser');
const db = require('../src/db');
const sec = require('../src/security');
const views = require('../src/views');

const app = express();
app.use(express.urlencoded({ extended: true }));
app.use(express.json());
app.use(cookieParser());

async function getAllData() {
    const [deptRows, teacherRows, currRows, newsRows, actRows, actImgRows, bannerRows, ciRows, faqRows] = await Promise.all([
        db.query('SELECT * FROM department_info LIMIT 1'),
        db.query('SELECT * FROM teachers ORDER BY display_order ASC, id ASC'),
        db.query('SELECT c.*, t.full_name AS coordinator_name FROM curriculum c LEFT JOIN teachers t ON c.coordinator_id = t.id ORDER BY c.id ASC'),
        db.query('SELECT n.*, a.full_name AS author_name FROM news n LEFT JOIN admins a ON n.author_id = a.id ORDER BY n.published_at DESC'),
        db.query('SELECT * FROM activities ORDER BY activity_date DESC, id DESC'),
        db.query('SELECT * FROM activity_images ORDER BY id ASC'),
        db.query('SELECT * FROM banners ORDER BY display_order ASC, id ASC'),
        db.query('SELECT * FROM contact_info LIMIT 1'),
        db.query('SELECT * FROM faqs ORDER BY display_order ASC, id ASC'),
    ]);

    if (teacherRows && currRows && newsRows) {
        return {
            dept: deptRows?.[0] || db.demoStore.departmentInfo,
            teachers: teacherRows,
            curriculum: currRows,
            news: newsRows,
            activities: actRows || [],
            activityImages: actImgRows || [],
            banners: bannerRows || [],
            contactInfo: ciRows?.[0] || db.demoStore.contactInfo,
            faqs: faqRows || [],
            isDemo: false,
        };
    }

    const teachersMap = Object.fromEntries(db.demoStore.teachers.map(t => [t.id, t.full_name]));
    return {
        dept: db.demoStore.departmentInfo,
        teachers: db.demoStore.teachers,
        curriculum: db.demoStore.curriculum.map(c => ({ ...c, coordinator_name: teachersMap[c.coordinator_id] || 'คณาจารย์ประจำแผนก' })),
        news: db.demoStore.news.map(n => ({ ...n, author_name: 'ผู้ดูแลระบบ แผนกวิชาคอมพิวเตอร์' })),
        activities: db.demoStore.activities,
        activityImages: db.demoStore.activityImages,
        banners: db.demoStore.banners,
        contactInfo: db.demoStore.contactInfo,
        faqs: db.demoStore.faqs,
        isDemo: true,
    };
}

// ======================= 1. FRONTEND (9 PAGES) =======================
app.get(['/', '/index.php'], async (req, res) => {
    const d = await getAllData();
    const published = d.news.filter(n => Number(n.is_published) === 1);
    const activityNews = published.filter(n => n.category === 'ข่าวกิจกรรม');
    res.send(views.renderHome({
        banners: d.banners,
        latestNews: published.slice(0, 3),
        activityNews,
        activities: d.activities,
        dept: d.dept,
        stats: { news: published.length, teachers: d.teachers.length, curriculum: d.curriculum.length, activities: d.activities.length },
        isDemo: d.isDemo,
        contactInfo: d.contactInfo,
    }));
});

app.get(['/about', '/about.php'], async (req, res) => {
    const d = await getAllData();
    res.send(views.renderAbout({ dept: d.dept, isDemo: d.isDemo, contactInfo: d.contactInfo }));
});

app.get(['/curriculum', '/curriculum.php'], async (req, res) => {
    const d = await getAllData();
    res.send(views.renderCurriculum({ curriculums: d.curriculum, isDemo: d.isDemo, contactInfo: d.contactInfo }));
});

app.get(['/teachers', '/teachers.php'], async (req, res) => {
    const d = await getAllData();
    res.send(views.renderTeachers({ teachers: d.teachers, isDemo: d.isDemo, contactInfo: d.contactInfo }));
});

app.get(['/news', '/news.php'], async (req, res) => {
    const d = await getAllData();
    const search = String(req.query.q || '').trim();
    const category = String(req.query.category || '').trim();
    let list = d.news.filter(n => Number(n.is_published) === 1);
    if (search) {
        const q = search.toLowerCase();
        list = list.filter(n => n.title.toLowerCase().includes(q) || n.summary.toLowerCase().includes(q));
    }
    if (category) list = list.filter(n => n.category === category);
    res.send(views.renderNews({ newsList: list, search, category, isDemo: d.isDemo, contactInfo: d.contactInfo }));
});

app.get(['/news-detail', '/news_detail.php'], async (req, res) => {
    const id = Number(req.query.id || 0);
    const d = await getAllData();
    const news = d.news.find(n => Number(n.id) === id && Number(n.is_published) === 1) || null;
    if (news && !d.isDemo) {
        await db.query('UPDATE news SET views = views + 1 WHERE id = ?', [id]);
        news.views = Number(news.views) + 1;
    }
    res.send(views.renderNewsDetail({ news, isDemo: d.isDemo, contactInfo: d.contactInfo }));
});

app.get('/gallery', async (req, res) => {
    const d = await getAllData();
    res.send(views.renderGallery({ activities: d.activities, images: d.activityImages, isDemo: d.isDemo, contactInfo: d.contactInfo }));
});

app.get('/faq', async (req, res) => {
    const d = await getAllData();
    res.send(views.renderFaq({ faqs: d.faqs, isDemo: d.isDemo, contactInfo: d.contactInfo }));
});

app.get(['/contact', '/contact.php'], async (req, res) => {
    const d = await getAllData();
    res.send(views.renderContact({ msg: req.query.msg, type: req.query.type, isDemo: d.isDemo, contactInfo: d.contactInfo }));
});

app.post('/contact', async (req, res) => {
    const { sender_name = '', sender_email = '', phone = '', subject = '', message = '' } = req.body || {};
    if (!sender_name.trim() || !sender_email.includes('@') || !subject.trim() || !message.trim()) {
        return res.redirect('/contact?type=danger&msg=' + encodeURIComponent('กรุณากรอกข้อมูลที่จำเป็นให้ครบถ้วน'));
    }
    const ok = await db.query('INSERT INTO contacts (sender_name, sender_email, phone, subject, message) VALUES (?, ?, ?, ?, ?)',
        [sender_name.trim(), sender_email.trim(), phone.trim(), subject.trim(), message.trim()]);
    if (!ok) {
        db.demoStore.contacts.unshift({ id: Date.now(), sender_name: sender_name.trim(), sender_email: sender_email.trim(), phone: phone.trim(), subject: subject.trim(), message: message.trim(), is_read: 0, created_at: new Date().toISOString() });
    }
    res.redirect('/contact?type=success&msg=' + encodeURIComponent('ส่งข้อความเรียบร้อยแล้ว เจ้าหน้าที่จะติดต่อกลับโดยเร็วที่สุด'));
});

// ======================= 2. ADMIN AUTH & DASHBOARD =======================
app.get(['/admin/login', '/admin/login.php'], (req, res) => {
    if (sec.getAdminFromReq(req)) return res.redirect('/admin');
    res.send(views.renderAdminLogin({ msg: req.query.msg, error: '' }));
});

app.post(['/admin/login', '/admin/login.php'], async (req, res) => {
    const username = String(req.body.username || '').trim();
    const password = String(req.body.password || '');
    const rows = await db.query('SELECT id, username, password_hash, full_name, role FROM admins WHERE username = ? LIMIT 1', [username]);
    const admin = rows ? rows[0] : db.demoStore.admins.find(a => a.username === username);
    if (!admin || !sec.verifyPassword(password, admin.password_hash)) {
        return res.send(views.renderAdminLogin({ msg: '', error: 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง' }));
    }
    const token = sec.signSession({ id: admin.id, username: admin.username, full_name: admin.full_name, role: admin.role });
    res.cookie(sec.SESSION_COOKIE, token, { httpOnly: true, sameSite: 'lax', path: '/' });
    res.redirect('/admin');
});

app.get(['/admin/logout', '/admin/logout.php'], (req, res) => {
    res.clearCookie(sec.SESSION_COOKIE, { path: '/' });
    res.redirect('/admin/login?msg=' + encodeURIComponent('ออกจากระบบเรียบร้อยแล้ว'));
});

app.get(['/admin', '/admin/index.php'], sec.requireAdmin, async (req, res) => {
    const d = await getAllData();
    const content = `
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3"><div class="card admin-stat-card p-3 border-start border-4 border-primary"><div class="small text-muted">จำนวนข่าวทั้งหมด</div><div class="fs-2 fw-bold text-primary">${d.news.length}</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card admin-stat-card p-3 border-start border-4 border-warning"><div class="small text-muted">จำนวนบุคลากร</div><div class="fs-2 fw-bold text-dark">${d.teachers.length}</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card admin-stat-card p-3 border-start border-4 border-info"><div class="small text-muted">จำนวนหลักสูตร</div><div class="fs-2 fw-bold text-info">${d.curriculum.length}</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card admin-stat-card p-3 border-start border-4 border-success"><div class="small text-muted">จำนวนกิจกรรม</div><div class="fs-2 fw-bold text-success">${d.activities.length}</div></div></div>
</div>
<div class="cd-card p-4"><h5 class="fw-bold mb-3">ข่าวประชาสัมพันธ์ล่าสุด</h5>
    <div class="table-responsive"><table class="table table-hover small mb-0"><thead><tr><th>หัวข้อ</th><th>หมวดหมู่</th><th>สถานะ</th><th>วันที่</th></tr></thead><tbody>
        ${d.news.slice(0, 6).map(n => `<tr><td>${views.e(n.title)}</td><td><span class="badge cd-badge-category">${views.e(n.category)}</span></td><td>${Number(n.is_published) === 1 ? '<span class="badge bg-success">เผยแพร่</span>' : '<span class="badge bg-secondary">ฉบับร่าง</span>'}</td><td>${views.formatDateTh(n.published_at)}</td></tr>`).join('')}
    </tbody></table></div>
</div>`;
    res.send(views.adminLayout({ title: 'Dashboard ภาพรวมระบบ', activePath: '/admin', admin: req.admin, msg: req.query.msg, type: req.query.type, content }));
});

// ======================= 3. ADMIN NEWS =======================
app.get('/admin/news', sec.requireAdmin, async (req, res) => {
    const d = await getAllData();
    const editId = Number(req.query.edit || 0);
    const edit = editId ? d.news.find(n => Number(n.id) === editId) : null;
    const cats = ['ข่าวประกาศ', 'ข่าวกิจกรรม', 'ข่าวรับสมัครนักเรียน', 'ข่าวสารจากแผนก'];
    const content = `
<div class="row g-4">
    <div class="col-lg-5"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">${edit ? 'แก้ไขข่าว' : 'เพิ่มข่าวใหม่'}</h5>
        <form action="/admin/news" method="POST">
            <input type="hidden" name="action" value="${edit ? 'update' : 'create'}">
            ${edit ? `<input type="hidden" name="id" value="${Number(edit.id)}">` : ''}
            <div class="mb-2"><label class="form-label fw-semibold small">หัวข้อข่าว *</label><input type="text" name="title" class="form-control" required value="${views.e(edit?.title || '')}"></div>
            <div class="mb-2"><label class="form-label fw-semibold small">หมวดหมู่</label><select name="category" class="form-select">${cats.map(c => `<option ${edit?.category === c ? 'selected' : ''}>${c}</option>`).join('')}</select></div>
            <div class="mb-2"><label class="form-label fw-semibold small">สรุปย่อ *</label><textarea name="summary" rows="2" class="form-control" required>${views.e(edit?.summary || '')}</textarea></div>
            <div class="mb-2"><label class="form-label fw-semibold small">เนื้อหา *</label><textarea name="content" rows="4" class="form-control" required>${views.e(edit?.content || '')}</textarea></div>
            <div class="mb-2"><label class="form-label fw-semibold small">URL รูปภาพ</label><input type="url" name="image_url" class="form-control" value="${views.e(edit?.image_url || '')}"></div>
            <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_published" id="pub" ${!edit || Number(edit.is_published) === 1 ? 'checked' : ''}><label class="form-check-label small" for="pub">เผยแพร่ข่าวทันที</label></div>
            <button class="btn btn-cd-primary btn-sm">${edit ? 'บันทึกแก้ไข' : 'เพิ่มข่าว'}</button> ${edit ? '<a href="/admin/news" class="btn btn-outline-secondary btn-sm">ยกเลิก</a>' : ''}
        </form>
    </div></div>
    <div class="col-lg-7"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">รายการข่าว (${d.news.length})</h5>
        <div class="table-responsive"><table class="table table-hover small align-middle"><thead><tr><th>ข่าว</th><th>สถานะ</th><th class="text-end">จัดการ</th></tr></thead><tbody>
            ${d.news.map(n => `<tr><td><div class="fw-semibold">${views.e(n.title)}</div><div class="text-muted">${views.e(n.category)} • ${views.formatDateTh(n.published_at)}</div></td><td>${Number(n.is_published) === 1 ? '<span class="badge bg-success">เผยแพร่</span>' : '<span class="badge bg-secondary">ซ่อน</span>'}</td><td class="text-end"><a href="/admin/news?edit=${Number(n.id)}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a><form action="/admin/news" method="POST" class="d-inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="${Number(n.id)}"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>`).join('')}
        </tbody></table></div>
    </div></div>
</div>`;
    res.send(views.adminLayout({ title: 'จัดการข่าวประชาสัมพันธ์', activePath: '/admin/news', admin: req.admin, msg: req.query.msg, type: req.query.type, content }));
});

app.post('/admin/news', sec.requireAdmin, async (req, res) => {
    const { action, id, title = '', category = 'ข่าวประกาศ', summary = '', content = '', image_url = '' } = req.body || {};
    const pub = req.body.is_published ? 1 : 0;
    if (action === 'delete' && id) {
        const ok = await db.query('DELETE FROM news WHERE id = ?', [Number(id)]);
        if (!ok) db.demoStore.news = db.demoStore.news.filter(n => Number(n.id) !== Number(id));
        return res.redirect('/admin/news?type=success&msg=' + encodeURIComponent('ลบข่าวเรียบร้อยแล้ว'));
    }
    if (action === 'create' && title.trim()) {
        const slug = `${sec.makeSlug(title)}-${Date.now().toString().slice(-4)}`;
        const ok = await db.query('INSERT INTO news (title, slug, category, summary, content, image_url, is_published, author_id, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())',
            [title.trim(), slug, category, summary.trim(), content.trim(), image_url.trim(), pub, req.admin.id]);
        if (!ok) db.demoStore.news.unshift({ id: Date.now(), title: title.trim(), slug, category, summary: summary.trim(), content: content.trim(), image_url: image_url.trim(), is_published: pub, views: 0, published_at: new Date().toISOString() });
        return res.redirect('/admin/news?type=success&msg=' + encodeURIComponent('เพิ่มข่าวเรียบร้อยแล้ว'));
    }
    if (action === 'update' && id) {
        const ok = await db.query('UPDATE news SET title=?, category=?, summary=?, content=?, image_url=?, is_published=? WHERE id=?',
            [title.trim(), category, summary.trim(), content.trim(), image_url.trim(), pub, Number(id)]);
        if (!ok) {
            const idx = db.demoStore.news.findIndex(n => Number(n.id) === Number(id));
            if (idx !== -1) Object.assign(db.demoStore.news[idx], { title: title.trim(), category, summary: summary.trim(), content: content.trim(), image_url: image_url.trim(), is_published: pub });
        }
        return res.redirect('/admin/news?type=success&msg=' + encodeURIComponent('แก้ไขข่าวเรียบร้อยแล้ว'));
    }
    res.redirect('/admin/news');
});

// ======================= 4. ADMIN TEACHERS =======================
app.get('/admin/teachers', sec.requireAdmin, async (req, res) => {
    const d = await getAllData();
    const editId = Number(req.query.edit || 0);
    const edit = editId ? d.teachers.find(t => Number(t.id) === editId) : null;
    const content = `
<div class="row g-4">
    <div class="col-lg-5"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">${edit ? 'แก้ไขข้อมูลบุคลากร' : 'เพิ่มบุคลากรใหม่'}</h5>
        <form action="/admin/teachers" method="POST">
            <input type="hidden" name="action" value="${edit ? 'update' : 'create'}">
            ${edit ? `<input type="hidden" name="id" value="${Number(edit.id)}">` : ''}
            <div class="mb-2"><label class="form-label fw-semibold small">ชื่อ-นามสกุล *</label><input type="text" name="full_name" class="form-control" required value="${views.e(edit?.full_name || '')}"></div>
            <div class="mb-2"><label class="form-label fw-semibold small">ตำแหน่ง *</label><input type="text" name="position" class="form-control" required value="${views.e(edit?.position || '')}"></div>
            <div class="mb-2"><label class="form-label fw-semibold small">วุฒิการศึกษา</label><input type="text" name="education" class="form-control" value="${views.e(edit?.education || '')}"></div>
            <div class="mb-2"><label class="form-label fw-semibold small">ความเชี่ยวชาญ *</label><input type="text" name="specialty" class="form-control" required value="${views.e(edit?.specialty || '')}"></div>
            <div class="row g-2 mb-2"><div class="col-6"><label class="form-label small">อีเมล</label><input type="email" name="email" class="form-control" value="${views.e(edit?.email || '')}"></div><div class="col-6"><label class="form-label small">โทร</label><input type="text" name="phone" class="form-control" value="${views.e(edit?.phone || '')}"></div></div>
            <div class="mb-3"><label class="form-label fw-semibold small">URL รูปภาพ</label><input type="url" name="photo_url" class="form-control" value="${views.e(edit?.photo_url || '')}"></div>
            <button class="btn btn-cd-primary btn-sm">${edit ? 'บันทึกแก้ไข' : 'เพิ่มบุคลากร'}</button> ${edit ? '<a href="/admin/teachers" class="btn btn-outline-secondary btn-sm">ยกเลิก</a>' : ''}
        </form>
    </div></div>
    <div class="col-lg-7"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">รายชื่อบุคลากร (${d.teachers.length} ท่าน)</h5>
        <div class="table-responsive"><table class="table table-hover small align-middle"><thead><tr><th>ชื่อ-นามสกุล</th><th>ตำแหน่ง</th><th class="text-end">จัดการ</th></tr></thead><tbody>
            ${d.teachers.map(t => `<tr><td class="fw-semibold">${views.e(t.full_name)}</td><td>${views.e(t.position)}</td><td class="text-end"><a href="/admin/teachers?edit=${Number(t.id)}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a><form action="/admin/teachers" method="POST" class="d-inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="${Number(t.id)}"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>`).join('')}
        </tbody></table></div>
    </div></div>
</div>`;
    res.send(views.adminLayout({ title: 'จัดการบุคลากร', activePath: '/admin/teachers', admin: req.admin, msg: req.query.msg, type: req.query.type, content }));
});

app.post('/admin/teachers', sec.requireAdmin, async (req, res) => {
    const { action, id, full_name = '', position = '', education = '', specialty = '', email = '', phone = '', photo_url = '' } = req.body || {};
    if (action === 'delete' && id) {
        const ok = await db.query('DELETE FROM teachers WHERE id = ?', [Number(id)]);
        if (!ok) db.demoStore.teachers = db.demoStore.teachers.filter(t => Number(t.id) !== Number(id));
        return res.redirect('/admin/teachers?type=success&msg=' + encodeURIComponent('ลบข้อมูลบุคลากรเรียบร้อยแล้ว'));
    }
    if (action === 'create' && full_name.trim()) {
        const ok = await db.query('INSERT INTO teachers (full_name, position, education, specialty, email, phone, photo_url) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [full_name.trim(), position.trim(), education.trim(), specialty.trim(), email.trim(), phone.trim(), photo_url.trim()]);
        if (!ok) db.demoStore.teachers.push({ id: Date.now(), full_name: full_name.trim(), position: position.trim(), education: education.trim(), specialty: specialty.trim(), email: email.trim(), phone: phone.trim(), photo_url: photo_url.trim() });
        return res.redirect('/admin/teachers?type=success&msg=' + encodeURIComponent('เพิ่มบุคลากรเรียบร้อยแล้ว'));
    }
    if (action === 'update' && id) {
        const ok = await db.query('UPDATE teachers SET full_name=?, position=?, education=?, specialty=?, email=?, phone=?, photo_url=? WHERE id=?',
            [full_name.trim(), position.trim(), education.trim(), specialty.trim(), email.trim(), phone.trim(), photo_url.trim(), Number(id)]);
        if (!ok) {
            const idx = db.demoStore.teachers.findIndex(t => Number(t.id) === Number(id));
            if (idx !== -1) Object.assign(db.demoStore.teachers[idx], { full_name: full_name.trim(), position: position.trim(), education: education.trim(), specialty: specialty.trim(), email: email.trim(), phone: phone.trim(), photo_url: photo_url.trim() });
        }
        return res.redirect('/admin/teachers?type=success&msg=' + encodeURIComponent('แก้ไขบุคลากรเรียบร้อยแล้ว'));
    }
    res.redirect('/admin/teachers');
});

// ======================= 5. ADMIN CURRICULUM =======================
app.get('/admin/curriculum', sec.requireAdmin, async (req, res) => {
    const d = await getAllData();
    const editId = Number(req.query.edit || 0);
    const edit = editId ? d.curriculum.find(c => Number(c.id) === editId) : null;
    const content = `
<div class="row g-4">
    <div class="col-lg-5"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">${edit ? 'แก้ไขหลักสูตร' : 'เพิ่มหลักสูตรใหม่'}</h5>
        <form action="/admin/curriculum" method="POST">
            <input type="hidden" name="action" value="${edit ? 'update' : 'create'}">
            ${edit ? `<input type="hidden" name="id" value="${Number(edit.id)}">` : ''}
            <div class="row g-2 mb-2"><div class="col-5"><label class="form-label small">รหัส *</label><input type="text" name="code" class="form-control" required value="${views.e(edit?.code || '')}"></div><div class="col-4"><label class="form-label small">ระดับ</label><select name="level" class="form-select"><option ${edit?.level === 'ปวช.' ? 'selected' : ''}>ปวช.</option><option ${edit?.level === 'ปวส.' ? 'selected' : ''}>ปวส.</option></select></div><div class="col-3"><label class="form-label small">ระยะเวลา</label><input type="text" name="duration" class="form-control" value="${views.e(edit?.duration || '2 ปี')}"></div></div>
            <div class="mb-2"><label class="form-label small">ชื่อหลักสูตร *</label><input type="text" name="title" class="form-control" required value="${views.e(edit?.title || '')}"></div>
            <div class="mb-2"><label class="form-label small">คำอธิบาย *</label><textarea name="description" rows="2" class="form-control" required>${views.e(edit?.description || '')}</textarea></div>
            <div class="mb-2"><label class="form-label small">รายละเอียดรายวิชา</label><textarea name="subjects_summary" rows="2" class="form-control">${views.e(edit?.subjects_summary || '')}</textarea></div>
            <div class="mb-3"><label class="form-label small">คุณสมบัติผู้สมัคร</label><input type="text" name="eligibility" class="form-control" value="${views.e(edit?.eligibility || '')}"></div>
            <button class="btn btn-cd-primary btn-sm">${edit ? 'บันทึกแก้ไข' : 'เพิ่มหลักสูตร'}</button> ${edit ? '<a href="/admin/curriculum" class="btn btn-outline-secondary btn-sm">ยกเลิก</a>' : ''}
        </form>
    </div></div>
    <div class="col-lg-7"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">รายการหลักสูตร (${d.curriculum.length})</h5>
        <table class="table table-hover small align-middle"><thead><tr><th>รหัส</th><th>ชื่อหลักสูตร</th><th class="text-end">จัดการ</th></tr></thead><tbody>
            ${d.curriculum.map(c => `<tr><td><span class="badge bg-warning text-dark">${views.e(c.code)}</span></td><td>${views.e(c.title)}</td><td class="text-end"><a href="/admin/curriculum?edit=${Number(c.id)}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a><form action="/admin/curriculum" method="POST" class="d-inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="${Number(c.id)}"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>`).join('')}
        </tbody></table>
    </div></div>
</div>`;
    res.send(views.adminLayout({ title: 'จัดการหลักสูตร', activePath: '/admin/curriculum', admin: req.admin, msg: req.query.msg, type: req.query.type, content }));
});

app.post('/admin/curriculum', sec.requireAdmin, async (req, res) => {
    const { action, id, code = '', title = '', level = 'ปวส.', duration = '2 ปี', description = '', subjects_summary = '', eligibility = '' } = req.body || {};
    if (action === 'delete' && id) {
        const ok = await db.query('DELETE FROM curriculum WHERE id = ?', [Number(id)]);
        if (!ok) db.demoStore.curriculum = db.demoStore.curriculum.filter(c => Number(c.id) !== Number(id));
        return res.redirect('/admin/curriculum?type=success&msg=' + encodeURIComponent('ลบหลักสูตรเรียบร้อยแล้ว'));
    }
    if (action === 'create' && title.trim()) {
        const ok = await db.query('INSERT INTO curriculum (code, title, level, duration, description, subjects_summary, eligibility) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [code.trim(), title.trim(), level, duration, description.trim(), subjects_summary.trim(), eligibility.trim()]);
        if (!ok) db.demoStore.curriculum.push({ id: Date.now(), code: code.trim(), title: title.trim(), level, duration, description: description.trim(), subjects_summary: subjects_summary.trim(), eligibility: eligibility.trim() });
        return res.redirect('/admin/curriculum?type=success&msg=' + encodeURIComponent('เพิ่มหลักสูตรเรียบร้อยแล้ว'));
    }
    if (action === 'update' && id) {
        const ok = await db.query('UPDATE curriculum SET code=?, title=?, level=?, duration=?, description=?, subjects_summary=?, eligibility=? WHERE id=?',
            [code.trim(), title.trim(), level, duration, description.trim(), subjects_summary.trim(), eligibility.trim(), Number(id)]);
        if (!ok) {
            const idx = db.demoStore.curriculum.findIndex(c => Number(c.id) === Number(id));
            if (idx !== -1) Object.assign(db.demoStore.curriculum[idx], { code: code.trim(), title: title.trim(), level, duration, description: description.trim(), subjects_summary: subjects_summary.trim(), eligibility: eligibility.trim() });
        }
        return res.redirect('/admin/curriculum?type=success&msg=' + encodeURIComponent('แก้ไขหลักสูตรเรียบร้อยแล้ว'));
    }
    res.redirect('/admin/curriculum');
});

// ======================= 6. ADMIN ACTIVITIES & ALBUM =======================
app.get('/admin/activities', sec.requireAdmin, async (req, res) => {
    const d = await getAllData();
    const content = `
<div class="row g-4">
    <div class="col-lg-5"><div class="cd-card p-4 mb-4"><h5 class="fw-bold text-primary mb-3">เพิ่มกิจกรรมใหม่</h5>
        <form action="/admin/activities" method="POST">
            <input type="hidden" name="action" value="create">
            <div class="mb-2"><label class="form-label small">ชื่อกิจกรรม *</label><input type="text" name="title" class="form-control" required></div>
            <div class="mb-2"><label class="form-label small">วันที่จัดกิจกรรม *</label><input type="date" name="activity_date" class="form-control" required></div>
            <div class="mb-2"><label class="form-label small">รายละเอียด *</label><textarea name="description" rows="2" class="form-control" required></textarea></div>
            <div class="mb-3"><label class="form-label small">URL ภาพปก *</label><input type="url" name="cover_url" class="form-control" required></div>
            <button class="btn btn-cd-primary btn-sm">เพิ่มกิจกรรม</button>
        </form>
    </div>
    <div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">เพิ่มรูปเข้าอัลบั้มกิจกรรม</h5>
        <form action="/admin/activities" method="POST">
            <input type="hidden" name="action" value="add_image">
            <div class="mb-2"><label class="form-label small">เลือกกิจกรรม</label><select name="activity_id" class="form-select">${d.activities.map(a => `<option value="${Number(a.id)}">${views.e(a.title)}</option>`).join('')}</select></div>
            <div class="mb-2"><label class="form-label small">URL รูปภาพ *</label><input type="url" name="image_url" class="form-control" required></div>
            <div class="mb-3"><label class="form-label small">คำบรรยายภาพ</label><input type="text" name="caption" class="form-control"></div>
            <button class="btn btn-cd-accent btn-sm">เพิ่มรูปลงอัลบั้ม</button>
        </form>
    </div></div>
    <div class="col-lg-7"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">รายการกิจกรรม (${d.activities.length})</h5>
        <table class="table table-hover small align-middle"><thead><tr><th>กิจกรรม</th><th>วันที่</th><th class="text-end">ลบ</th></tr></thead><tbody>
            ${d.activities.map(a => `<tr><td><div class="fw-semibold">${views.e(a.title)}</div><div class="text-muted">${d.activityImages.filter(i => Number(i.activity_id) === Number(a.id)).length} ภาพในอัลบั้ม</div></td><td>${views.formatDateTh(a.activity_date)}</td><td class="text-end"><form action="/admin/activities" method="POST"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="${Number(a.id)}"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>`).join('')}
        </tbody></table>
    </div></div>
</div>`;
    res.send(views.adminLayout({ title: 'จัดการกิจกรรมและอัลบั้มภาพ', activePath: '/admin/activities', admin: req.admin, msg: req.query.msg, type: req.query.type, content }));
});

app.post('/admin/activities', sec.requireAdmin, async (req, res) => {
    const { action, id, activity_id, title = '', activity_date = '', description = '', cover_url = '', image_url = '', caption = '' } = req.body || {};
    if (action === 'delete' && id) {
        const ok = await db.query('DELETE FROM activities WHERE id = ?', [Number(id)]);
        if (!ok) db.demoStore.activities = db.demoStore.activities.filter(a => Number(a.id) !== Number(id));
        return res.redirect('/admin/activities?type=success&msg=' + encodeURIComponent('ลบกิจกรรมเรียบร้อยแล้ว'));
    }
    if (action === 'create' && title.trim()) {
        const ok = await db.query('INSERT INTO activities (title, description, activity_date, cover_url) VALUES (?, ?, ?, ?)', [title.trim(), description.trim(), activity_date, cover_url.trim()]);
        if (!ok) db.demoStore.activities.unshift({ id: Date.now(), title: title.trim(), description: description.trim(), activity_date, cover_url: cover_url.trim() });
        return res.redirect('/admin/activities?type=success&msg=' + encodeURIComponent('เพิ่มกิจกรรมเรียบร้อยแล้ว'));
    }
    if (action === 'add_image' && activity_id && image_url.trim()) {
        const ok = await db.query('INSERT INTO activity_images (activity_id, image_url, caption) VALUES (?, ?, ?)', [Number(activity_id), image_url.trim(), caption.trim()]);
        if (!ok) db.demoStore.activityImages.push({ id: Date.now(), activity_id: Number(activity_id), image_url: image_url.trim(), caption: caption.trim() });
        return res.redirect('/admin/activities?type=success&msg=' + encodeURIComponent('เพิ่มรูปภาพเข้าอัลบั้มเรียบร้อยแล้ว'));
    }
    res.redirect('/admin/activities');
});

// ======================= 7. ADMIN BANNERS =======================
app.get('/admin/banners', sec.requireAdmin, async (req, res) => {
    const d = await getAllData();
    const content = `
<div class="row g-4">
    <div class="col-lg-5"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">เพิ่มแบนเนอร์ใหม่</h5>
        <form action="/admin/banners" method="POST">
            <input type="hidden" name="action" value="create">
            <div class="mb-2"><label class="form-label small">หัวข้อแบนเนอร์ *</label><input type="text" name="title" class="form-control" required></div>
            <div class="mb-2"><label class="form-label small">คำบรรยาย</label><input type="text" name="subtitle" class="form-control"></div>
            <div class="mb-2"><label class="form-label small">URL รูปแบนเนอร์ *</label><input type="url" name="image_url" class="form-control" required></div>
            <div class="mb-3"><label class="form-label small">ลิงก์ปลายทาง</label><input type="text" name="link_url" class="form-control" value="/curriculum"></div>
            <button class="btn btn-cd-primary btn-sm">เพิ่มแบนเนอร์</button>
        </form>
    </div></div>
    <div class="col-lg-7"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">รายการแบนเนอร์ (${d.banners.length})</h5>
        <table class="table table-hover small align-middle"><thead><tr><th>หัวข้อ</th><th class="text-end">ลบ</th></tr></thead><tbody>
            ${d.banners.map(b => `<tr><td><div class="fw-semibold">${views.e(b.title)}</div><div class="text-muted">${views.e(b.subtitle)}</div></td><td class="text-end"><form action="/admin/banners" method="POST"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="${Number(b.id)}"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>`).join('')}
        </tbody></table>
    </div></div>
</div>`;
    res.send(views.adminLayout({ title: 'จัดการแบนเนอร์', activePath: '/admin/banners', admin: req.admin, msg: req.query.msg, type: req.query.type, content }));
});

app.post('/admin/banners', sec.requireAdmin, async (req, res) => {
    const { action, id, title = '', subtitle = '', image_url = '', link_url = '' } = req.body || {};
    if (action === 'delete' && id) {
        const ok = await db.query('DELETE FROM banners WHERE id = ?', [Number(id)]);
        if (!ok) db.demoStore.banners = db.demoStore.banners.filter(b => Number(b.id) !== Number(id));
        return res.redirect('/admin/banners?type=success&msg=' + encodeURIComponent('ลบแบนเนอร์เรียบร้อยแล้ว'));
    }
    if (action === 'create' && title.trim()) {
        const ok = await db.query('INSERT INTO banners (title, subtitle, image_url, link_url) VALUES (?, ?, ?, ?)', [title.trim(), subtitle.trim(), image_url.trim(), link_url.trim()]);
        if (!ok) db.demoStore.banners.push({ id: Date.now(), title: title.trim(), subtitle: subtitle.trim(), image_url: image_url.trim(), link_url: link_url.trim(), display_order: 9 });
        return res.redirect('/admin/banners?type=success&msg=' + encodeURIComponent('เพิ่มแบนเนอร์เรียบร้อยแล้ว'));
    }
    res.redirect('/admin/banners');
});

// ======================= 8. ADMIN CONTACT INFO & MESSAGES =======================
app.get('/admin/contact-info', sec.requireAdmin, async (req, res) => {
    const d = await getAllData();
    const rows = await db.query('SELECT * FROM contacts ORDER BY created_at DESC');
    const msgs = rows || db.demoStore.contacts;
    const ci = d.contactInfo;
    const content = `
<div class="row g-4">
    <div class="col-lg-5"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">แก้ไขข้อมูลติดต่อแผนก</h5>
        <form action="/admin/contact-info" method="POST">
            <div class="mb-2"><label class="form-label small">ที่อยู่ *</label><textarea name="address" rows="2" class="form-control" required>${views.e(ci.address)}</textarea></div>
            <div class="mb-2"><label class="form-label small">เบอร์โทรศัพท์ *</label><input type="text" name="phone" class="form-control" required value="${views.e(ci.phone)}"></div>
            <div class="mb-2"><label class="form-label small">อีเมล *</label><input type="email" name="email" class="form-control" required value="${views.e(ci.email)}"></div>
            <div class="mb-2"><label class="form-label small">URL แผนที่ (Google Maps Embed)</label><input type="url" name="map_embed_url" class="form-control" value="${views.e(ci.map_embed_url)}"></div>
            <div class="mb-3"><label class="form-label small">ช่องทางติดต่ออื่นๆ</label><input type="text" name="other_channels" class="form-control" value="${views.e(ci.other_channels || '')}"></div>
            <button class="btn btn-cd-primary btn-sm">บันทึกข้อมูลติดต่อ</button>
        </form>
    </div></div>
    <div class="col-lg-7"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">ข้อความจากหน้าติดต่อเรา (${msgs.length})</h5>
        <table class="table table-hover small"><thead><tr><th>ผู้ส่ง</th><th>หัวข้อ / ข้อความ</th></tr></thead><tbody>
            ${msgs.length === 0 ? '<tr><td colspan="2" class="text-center text-muted">ยังไม่มีข้อความติดต่อ</td></tr>' : msgs.map(m => `<tr><td><strong>${views.e(m.sender_name)}</strong><div class="text-muted">${views.e(m.sender_email)}</div></td><td><strong>${views.e(m.subject)}</strong><div class="text-muted">${views.e(m.message)}</div></td></tr>`).join('')}
        </tbody></table>
    </div></div>
</div>`;
    res.send(views.adminLayout({ title: 'จัดการข้อมูลติดต่อและแผนที่', activePath: '/admin/contact-info', admin: req.admin, msg: req.query.msg, type: req.query.type, content }));
});

app.post('/admin/contact-info', sec.requireAdmin, async (req, res) => {
    const { address = '', phone = '', email = '', map_embed_url = '', other_channels = '' } = req.body || {};
    const ok = await db.query('UPDATE contact_info SET address=?, phone=?, email=?, map_embed_url=?, other_channels=? WHERE id=1',
        [address.trim(), phone.trim(), email.trim(), map_embed_url.trim(), other_channels.trim()]);
    if (!ok) Object.assign(db.demoStore.contactInfo, { address: address.trim(), phone: phone.trim(), email: email.trim(), map_embed_url: map_embed_url.trim(), other_channels: other_channels.trim() });
    res.redirect('/admin/contact-info?type=success&msg=' + encodeURIComponent('บันทึกข้อมูลติดต่อเรียบร้อยแล้ว'));
});

// ======================= 9. ADMIN FAQS =======================
app.get('/admin/faqs', sec.requireAdmin, async (req, res) => {
    const d = await getAllData();
    const content = `
<div class="row g-4">
    <div class="col-lg-5"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">เพิ่มคำถามที่พบบ่อย</h5>
        <form action="/admin/faqs" method="POST">
            <input type="hidden" name="action" value="create">
            <div class="mb-2"><label class="form-label small">หมวดหมู่</label><select name="category" class="form-select"><option>การสมัครเรียน</option><option>หลักสูตร</option><option>การเรียน</option></select></div>
            <div class="mb-2"><label class="form-label small">คำถาม *</label><input type="text" name="question" class="form-control" required></div>
            <div class="mb-3"><label class="form-label small">คำตอบ *</label><textarea name="answer" rows="3" class="form-control" required></textarea></div>
            <button class="btn btn-cd-primary btn-sm">เพิ่มคำถาม</button>
        </form>
    </div></div>
    <div class="col-lg-7"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">รายการ FAQ (${d.faqs.length})</h5>
        <table class="table table-hover small align-middle"><thead><tr><th>คำถาม</th><th class="text-end">ลบ</th></tr></thead><tbody>
            ${d.faqs.map(f => `<tr><td><span class="badge cd-badge-category me-1">${views.e(f.category)}</span><strong>${views.e(f.question)}</strong><div class="text-muted">${views.e(f.answer)}</div></td><td class="text-end"><form action="/admin/faqs" method="POST"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="${Number(f.id)}"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>`).join('')}
        </tbody></table>
    </div></div>
</div>`;
    res.send(views.adminLayout({ title: 'จัดการคำถามที่พบบ่อย (FAQ)', activePath: '/admin/faqs', admin: req.admin, msg: req.query.msg, type: req.query.type, content }));
});

app.post('/admin/faqs', sec.requireAdmin, async (req, res) => {
    const { action, id, category = 'การสมัครเรียน', question = '', answer = '' } = req.body || {};
    if (action === 'delete' && id) {
        const ok = await db.query('DELETE FROM faqs WHERE id = ?', [Number(id)]);
        if (!ok) db.demoStore.faqs = db.demoStore.faqs.filter(f => Number(f.id) !== Number(id));
        return res.redirect('/admin/faqs?type=success&msg=' + encodeURIComponent('ลบคำถามเรียบร้อยแล้ว'));
    }
    if (action === 'create' && question.trim()) {
        const ok = await db.query('INSERT INTO faqs (category, question, answer) VALUES (?, ?, ?)', [category, question.trim(), answer.trim()]);
        if (!ok) db.demoStore.faqs.push({ id: Date.now(), category, question: question.trim(), answer: answer.trim(), display_order: 9 });
        return res.redirect('/admin/faqs?type=success&msg=' + encodeURIComponent('เพิ่มคำถามเรียบร้อยแล้ว'));
    }
    res.redirect('/admin/faqs');
});

// ======================= 10. ADMIN ACCOUNTS & ROLES =======================
app.get('/admin/admins', sec.requireAdmin, async (req, res) => {
    const rows = await db.query('SELECT id, username, full_name, email, role FROM admins ORDER BY id ASC');
    const list = rows || db.demoStore.admins;
    const content = `
<div class="row g-4">
    <div class="col-lg-5"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">เพิ่มบัญชีผู้ดูแล</h5>
        <form action="/admin/admins" method="POST">
            <input type="hidden" name="action" value="create">
            <div class="mb-2"><label class="form-label small">ชื่อผู้ใช้ (Username) *</label><input type="text" name="username" class="form-control" required></div>
            <div class="mb-2"><label class="form-label small">รหัสผ่าน *</label><input type="password" name="password" class="form-control" required></div>
            <div class="mb-2"><label class="form-label small">ชื่อ-นามสกุล *</label><input type="text" name="full_name" class="form-control" required></div>
            <div class="mb-2"><label class="form-label small">อีเมล</label><input type="email" name="email" class="form-control"></div>
            <div class="mb-3"><label class="form-label small">สิทธิ์การใช้งาน</label><select name="role" class="form-select"><option>Super Admin</option><option>Admin</option><option>Editor</option></select></div>
            <button class="btn btn-cd-primary btn-sm">เพิ่มบัญชีผู้ดูแล</button>
        </form>
    </div></div>
    <div class="col-lg-7"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">รายชื่อผู้ดูแลระบบ (${list.length})</h5>
        <table class="table table-hover small align-middle"><thead><tr><th>ผู้ใช้</th><th>สิทธิ์</th><th class="text-end">จัดการ</th></tr></thead><tbody>
            ${list.map(a => `<tr><td><strong>${views.e(a.username)}</strong><div class="text-muted">${views.e(a.full_name)}</div></td><td><span class="badge bg-primary">${views.e(a.role)}</span></td><td class="text-end"><form action="/admin/admins" method="POST" class="d-inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="${Number(a.id)}"><button class="btn btn-sm btn-outline-danger" ${Number(a.id) === Number(req.admin.id) ? 'disabled' : ''}><i class="bi bi-trash"></i></button></form></td></tr>`).join('')}
        </tbody></table>
    </div></div>
</div>`;
    res.send(views.adminLayout({ title: 'จัดการบัญชีผู้ดูแลระบบ', activePath: '/admin/admins', admin: req.admin, msg: req.query.msg, type: req.query.type, content }));
});

app.post('/admin/admins', sec.requireAdmin, async (req, res) => {
    const { action, id, username = '', password = '', full_name = '', email = '', role = 'Admin' } = req.body || {};
    if (action === 'delete' && id && Number(id) !== Number(req.admin.id)) {
        const ok = await db.query('DELETE FROM admins WHERE id = ?', [Number(id)]);
        if (!ok) db.demoStore.admins = db.demoStore.admins.filter(a => Number(a.id) !== Number(id));
        return res.redirect('/admin/admins?type=success&msg=' + encodeURIComponent('ลบบัญชีผู้ดูแลเรียบร้อยแล้ว'));
    }
    if (action === 'create' && username.trim() && password) {
        const hash = sec.hashPassword(password);
        const ok = await db.query('INSERT INTO admins (username, password_hash, full_name, email, role) VALUES (?, ?, ?, ?, ?)',
            [username.trim(), hash, full_name.trim(), email.trim(), role]);
        if (!ok) db.demoStore.admins.push({ id: Date.now(), username: username.trim(), password_hash: hash, full_name: full_name.trim(), email: email.trim(), role });
        return res.redirect('/admin/admins?type=success&msg=' + encodeURIComponent('เพิ่มบัญชีผู้ดูแลเรียบร้อยแล้ว'));
    }
    res.redirect('/admin/admins');
});

app.get('/db-status', async (req, res) => {
    const ready = await db.ensureSchema();
    const err = db.getLastDbError();
    res.json({
        connected: Boolean(ready && !err),
        mode: ready && !err ? 'MySQL (Production)' : 'Demo Mode',
        hostConfigured: Boolean(process.env.DB_HOST),
        databaseConfigured: Boolean(process.env.DB_NAME),
        schemaReady: db.isSchemaReady(),
        error: err || null,
    });
});

module.exports = app;
