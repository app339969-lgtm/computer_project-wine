const { escapeHtml: e, sanitizeRichText, formatDateTh } = require('./security');

const SITE_NAME = 'แผนกวิชาคอมพิวเตอร์';
const SITE_SUBTITLE = 'Computer Department';

function publicLayout({ title, activePath, isDemo, contactInfo, content }) {
    const navItems = [
        { href: '/', label: 'หน้าแรก', key: '/' },
        { href: '/about', label: 'เกี่ยวกับแผนก', key: '/about' },
        { href: '/curriculum', label: 'หลักสูตร', key: '/curriculum' },
        { href: '/teachers', label: 'บุคลากร', key: '/teachers' },
        { href: '/news', label: 'ข่าวประชาสัมพันธ์', key: '/news' },
        { href: '/gallery', label: 'กิจกรรม', key: '/gallery' },
        { href: '/faq', label: 'FAQ', key: '/faq' },
        { href: '/contact', label: 'ติดต่อเรา', key: '/contact' },
    ];

    const demoBanner = isDemo
        ? `<div class="bg-warning-subtle text-dark text-center py-1 px-3 border-bottom border-warning-subtle" style="font-size:0.78rem;">
               <i class="bi bi-info-circle me-1"></i>Demo Mode (ข้อมูลตัวอย่าง — เชื่อมต่อ MySQL ได้ที่ Vercel Env Vars)
           </div>`
        : '';

    return `<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>${e(title)} | ${e(SITE_NAME)}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Noto+Sans+Thai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>
${demoBanner}
<nav class="navbar navbar-expand-lg navbar-dark cd-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="/">
            <span class="cd-brand-badge"><i class="bi bi-cpu-fill"></i></span>
            <span>
                <span class="d-block lh-1">${e(SITE_NAME)}</span>
                <small class="fw-normal text-warning" style="font-size: 0.68rem;">${e(SITE_SUBTITLE)}</small>
            </span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 mt-3 mt-lg-0">
                ${navItems.map(n => `<li class="nav-item"><a class="nav-link ${activePath === n.key ? 'active' : ''}" href="${n.href}">${n.label}</a></li>`).join('')}
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a class="btn btn-cd-accent btn-sm px-3" href="/admin/login"><i class="bi bi-shield-lock me-1"></i>Admin</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<main>${content}</main>
<footer class="cd-footer pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="cd-brand-badge"><i class="bi bi-cpu-fill"></i></span>
                    <div><h6 class="mb-0 text-white fw-bold">${e(SITE_NAME)}</h6><small class="text-warning">${e(SITE_SUBTITLE)}</small></div>
                </div>
                <p class="small mb-0 opacity-75">มุ่งมั่นพัฒนากำลังคนด้านเทคโนโลยีสารสนเทศ การเขียนโปรแกรม ระบบเครือข่าย และนวัตกรรมดิจิทัลสู่มาตรฐานวิชาชีพ</p>
            </div>
            <div class="col-lg-4 col-md-6">
                <h6 class="text-warning fw-bold mb-3 small text-uppercase">เมนูลัด</h6>
                <div class="row small">
                    <div class="col-6 d-grid gap-2">
                        <a href="/">หน้าแรก</a>
                        <a href="/about">เกี่ยวกับแผนก</a>
                        <a href="/curriculum">หลักสูตร</a>
                        <a href="/teachers">บุคลากร</a>
                    </div>
                    <div class="col-6 d-grid gap-2">
                        <a href="/news">ข่าวประชาสัมพันธ์</a>
                        <a href="/gallery">กิจกรรมและภาพถ่าย</a>
                        <a href="/faq">คำถามที่พบบ่อย</a>
                        <a href="/contact">ติดต่อเรา</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <h6 class="text-warning fw-bold mb-3 small text-uppercase">ติดต่อแผนก</h6>
                <ul class="list-unstyled small d-grid gap-2 opacity-85 mb-0">
                    <li><i class="bi bi-geo-alt-fill text-warning me-2"></i>${e(contactInfo.address)}</li>
                    <li><i class="bi bi-telephone-fill text-warning me-2"></i>${e(contactInfo.phone)}</li>
                    <li><i class="bi bi-envelope-fill text-warning me-2"></i>${e(contactInfo.email)}</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-4 opacity-25">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center small opacity-75">
            <span>&copy; ${new Date().getFullYear()} ${e(SITE_NAME)}. All rights reserved.</span>
            <span>Computer Department Public Relations Website</span>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/main.js"></script>
</body>
</html>`;
}

function renderHome({ banners, latestNews, activityNews, activities, dept, stats, isDemo, contactInfo }) {
    const bannerSlides = banners.length > 0 ? banners : [{
        title: `ยินดีต้อนรับสู่${SITE_NAME}`,
        subtitle: dept.intro,
        image_url: 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1200&q=80',
        link_url: '/curriculum',
    }];

    const content = `
<section id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        ${bannerSlides.map((b, idx) => `
        <div class="carousel-item ${idx === 0 ? 'active' : ''}">
            <div class="cd-hero" style="background: linear-gradient(105deg, rgba(9,36,66,0.92) 0%, rgba(15,61,110,0.78) 65%, rgba(15,61,110,0.65) 100%), url('${e(b.image_url)}') center/cover no-repeat;">
                <div class="container">
                    <div class="col-lg-7">
                        <span class="cd-hero-pill mb-3"><i class="bi bi-stars"></i> ${e(dept.dept_name)}</span>
                        <h1 class="display-6 fw-bold mb-3">${e(b.title)}</h1>
                        <p class="fs-6 opacity-90 mb-4">${e(b.subtitle)}</p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="${e(b.link_url || '/curriculum')}" class="btn btn-cd-accent"><i class="bi bi-journal-code me-2"></i>ดูหลักสูตร</a>
                            <a href="/contact" class="btn btn-outline-light rounded-3"><i class="bi bi-chat-dots me-2"></i>ติดต่อเรา</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>`).join('')}
    </div>
    ${bannerSlides.length > 1 ? `
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>` : ''}
</section>

<section class="cd-stats-float">
    <div class="container">
        <div class="cd-stats-box py-3 px-4">
            <div class="row g-3 text-center align-items-center">
                <div class="col-6 col-md-3 border-end-md"><div class="fs-3 fw-bold text-primary lh-1">${stats.news}</div><div class="small text-muted mt-1">ข่าวประชาสัมพันธ์</div></div>
                <div class="col-6 col-md-3 border-end-md"><div class="fs-3 fw-bold text-primary lh-1">${stats.teachers}</div><div class="small text-muted mt-1">คณาจารย์ผู้สอน</div></div>
                <div class="col-6 col-md-3 border-end-md"><div class="fs-3 fw-bold text-primary lh-1">${stats.curriculum}</div><div class="small text-muted mt-1">หลักสูตรเปิดสอน</div></div>
                <div class="col-6 col-md-3"><div class="fs-3 fw-bold text-primary lh-1">${stats.activities}</div><div class="small text-muted mt-1">กิจกรรมและโครงการ</div></div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="cd-card p-4 bg-white mb-5">
            <div class="row align-items-center g-3">
                <div class="col-lg-9">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="cd-icon-box flex-shrink-0"><i class="bi bi-mortarboard-fill"></i></span>
                        <div>
                            <h4 class="fw-bold text-primary mb-0">แนะนำ${e(dept.dept_name)}</h4>
                            <small class="text-muted">${e(dept.philosophy)}</small>
                        </div>
                    </div>
                    <p class="text-secondary small mb-0">${e(dept.intro)}</p>
                </div>
                <div class="col-lg-3 text-lg-end">
                    <a href="/about" class="btn btn-cd-primary btn-sm">เกี่ยวกับแผนก <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-end mb-4">
            <div><h2 class="cd-section-title mb-1">ข่าวประชาสัมพันธ์ล่าสุด</h2><p class="text-muted small mb-0">ข่าวประกาศ ข่าวรับสมัคร และข่าวสารจากแผนก</p></div>
            <a href="/news" class="btn btn-outline-primary btn-sm rounded-3">ดูทั้งหมด <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4 mb-5">
            ${latestNews.map(item => `
            <div class="col-md-6 col-lg-4">
                <article class="cd-card h-100 d-flex flex-column">
                    <img src="${e(item.image_url || 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80')}" alt="${e(item.title)}" class="cd-card-img">
                    <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge cd-badge-category">${e(item.category)}</span>
                            <small class="text-muted" style="font-size:0.78rem;"><i class="bi bi-calendar3 me-1"></i>${formatDateTh(item.published_at)}</small>
                        </div>
                        <h6 class="fw-bold mb-2 line-clamp-2">${e(item.title)}</h6>
                        <p class="text-muted small flex-grow-1 line-clamp-3 mb-3">${e(item.summary)}</p>
                        <a href="/news-detail?id=${Number(item.id)}" class="btn btn-cd-primary btn-sm align-self-start">อ่านรายละเอียด</a>
                    </div>
                </article>
            </div>`).join('')}
        </div>

        <div class="d-flex justify-content-between align-items-end mb-4">
            <div><h2 class="cd-section-title mb-1">กิจกรรมและภาพถ่ายล่าสุด</h2><p class="text-muted small mb-0">บรรยากาศการเรียนรู้และโครงการนักศึกษา</p></div>
            <a href="/gallery" class="btn btn-outline-primary btn-sm rounded-3">ดูอัลบั้มทั้งหมด <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4">
            ${activities.slice(0, 2).map(a => `
            <div class="col-md-6">
                <div class="cd-card h-100 d-flex flex-column">
                    <img src="${e(a.cover_url)}" alt="${e(a.title)}" class="cd-card-img">
                    <div class="p-3 p-lg-4">
                        <small class="text-primary fw-semibold"><i class="bi bi-calendar-event me-1"></i>${formatDateTh(a.activity_date)}</small>
                        <h6 class="fw-bold mt-1 mb-1">${e(a.title)}</h6>
                        <p class="text-muted small line-clamp-2 mb-0">${e(a.description)}</p>
                    </div>
                </div>
            </div>`).join('')}
            ${activityNews.slice(0, 1).map(n => `
            <div class="col-12">
                <div class="cd-card p-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 bg-white">
                    <div class="small"><span class="badge cd-badge-category me-2">${e(n.category)}</span><strong>${e(n.title)}</strong> <span class="text-muted ms-2">${formatDateTh(n.published_at)}</span></div>
                    <a href="/news-detail?id=${Number(n.id)}" class="btn btn-sm btn-cd-accent flex-shrink-0">อ่านข่าวกิจกรรม</a>
                </div>
            </div>`).join('')}
        </div>
    </div>
</section>`;
    return publicLayout({ title: 'หน้าแรก', activePath: '/', isDemo, contactInfo, content });
}

function renderAbout({ dept, isDemo, contactInfo }) {
    const content = `
<section class="cd-page-header"><div class="container"><h2 class="fw-bold mb-1">เกี่ยวกับ${e(dept.dept_name)}</h2><p class="mb-0 small opacity-85">ประวัติความเป็นมา วิสัยทัศน์ พันธกิจ และปรัชญาของแผนก</p></div></section>
<section class="py-5"><div class="container">
    <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-6">
            <h3 class="cd-section-title mb-3">ประวัติความเป็นมา</h3>
            <p class="text-secondary">${e(dept.history)}</p>
            <div class="p-3 rounded-3 bg-warning bg-opacity-10 border border-warning-subtle mt-3">
                <div class="fw-bold text-primary small mb-1"><i class="bi bi-award-fill text-warning me-2"></i>ปรัชญาของแผนก</div>
                <div class="text-dark fw-semibold">${e(dept.philosophy)}</div>
            </div>
        </div>
        <div class="col-lg-6"><img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?w=900&q=80" alt="ห้องปฏิบัติการคอมพิวเตอร์" class="img-fluid rounded-4 shadow-sm"></div>
    </div>
    <div class="row g-4">
        <div class="col-md-6"><div class="cd-card p-4 h-100"><div class="cd-icon-box mb-3"><i class="bi bi-eye-fill"></i></div><h5 class="fw-bold text-primary">วิสัยทัศน์ (Vision)</h5><p class="text-muted small mb-0">${e(dept.vision)}</p></div></div>
        <div class="col-md-6"><div class="cd-card p-4 h-100"><div class="cd-icon-box mb-3"><i class="bi bi-bullseye"></i></div><h5 class="fw-bold text-primary">พันธกิจ (Mission)</h5><div class="text-muted small">${nl2br(e(dept.mission))}</div></div></div>
    </div>
</div></section>`;
    return publicLayout({ title: 'เกี่ยวกับแผนก', activePath: '/about', isDemo, contactInfo, content });
}

function renderCurriculum({ curriculums, isDemo, contactInfo }) {
    const content = `
<section class="cd-page-header"><div class="container"><h2 class="fw-bold mb-1">หลักสูตรการเรียนการสอน</h2><p class="mb-0 small opacity-85">หลักสูตรที่เปิดสอน ระดับการศึกษา รายละเอียดรายวิชา ระยะเวลา และคุณสมบัติผู้สมัคร</p></div></section>
<section class="py-5"><div class="container">
    <div class="row g-4">
        ${curriculums.map(c => `
        <div class="col-lg-6">
            <div class="cd-card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <div><span class="badge bg-warning text-dark fw-semibold mb-1">${e(c.code)}</span><h5 class="fw-bold mb-0">${e(c.title)}</h5></div>
                    <span class="badge bg-primary">${e(c.level)} • ${e(c.duration)}</span>
                </div>
                <p class="text-secondary small">${e(c.description)}</p>
                <div class="bg-light rounded-3 p-3 mb-2"><div class="fw-semibold small text-primary mb-1"><i class="bi bi-book me-1"></i>รายละเอียดรายวิชาสำคัญ</div><div class="small text-muted">${e(c.subjects_summary)}</div></div>
                <div class="bg-warning bg-opacity-10 rounded-3 p-3 mb-3"><div class="fw-semibold small text-dark mb-1"><i class="bi bi-person-check me-1 text-primary"></i>คุณสมบัติผู้สมัคร</div><div class="small text-secondary">${e(c.eligibility || 'ตามเกณฑ์สำนักงานคณะกรรมการการอาชีวศึกษา')}</div></div>
                <div class="small text-muted mt-auto"><i class="bi bi-person-badge text-primary me-1"></i>อาจารย์ผู้รับผิดชอบ: <strong>${e(c.coordinator_name || 'คณาจารย์ประจำแผนก')}</strong></div>
            </div>
        </div>`).join('')}
    </div>
</div></section>`;
    return publicLayout({ title: 'หลักสูตร', activePath: '/curriculum', isDemo, contactInfo, content });
}

function renderTeachers({ teachers, isDemo, contactInfo }) {
    const content = `
<section class="cd-page-header"><div class="container"><h2 class="fw-bold mb-1">บุคลากรและครูผู้สอน (${teachers.length} ท่าน)</h2><p class="mb-0 small opacity-85">คณาจารย์ผู้เชี่ยวชาญประจำ${e(SITE_NAME)}</p></div></section>
<section class="py-5"><div class="container">
    <div class="row g-4">
        ${teachers.map(t => `
        <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="cd-card p-4 h-100 text-center d-flex flex-column">
                <div class="mb-3">
                    <img src="${e(t.photo_url || 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80')}" alt="${e(t.full_name)}" class="cd-teacher-avatar">
                </div>
                <h6 class="fw-bold mb-1">${e(t.full_name)}</h6>
                <div class="text-primary fw-semibold mb-2" style="font-size:0.8rem;">${e(t.position)}</div>
                ${t.education ? `<div class="text-muted mb-2" style="font-size:0.78rem;"><i class="bi bi-mortarboard me-1"></i>${e(t.education)}</div>` : ''}
                <p class="text-secondary mb-3 flex-grow-1 line-clamp-2" style="font-size:0.8rem;">${e(t.specialty)}</p>
                <div class="border-top pt-2 text-muted d-grid gap-1" style="font-size:0.76rem;">
                    ${t.email ? `<div class="text-truncate"><i class="bi bi-envelope me-1 text-primary"></i>${e(t.email)}</div>` : ''}
                    ${t.phone ? `<div><i class="bi bi-telephone me-1 text-primary"></i>${e(t.phone)}</div>` : ''}
                </div>
            </div>
        </div>`).join('')}
    </div>
</div></section>`;
    return publicLayout({ title: 'บุคลากร', activePath: '/teachers', isDemo, contactInfo, content });
}

function renderNews({ newsList, search, category, isDemo, contactInfo }) {
    const categories = ['ข่าวประกาศ', 'ข่าวกิจกรรม', 'ข่าวรับสมัครนักเรียน', 'ข่าวสารจากแผนก'];
    const content = `
<section class="cd-page-header"><div class="container"><h2 class="fw-bold mb-1">ข่าวประชาสัมพันธ์</h2><p class="mb-0 small opacity-85">ข่าวประกาศ ข่าวกิจกรรม ข่าวรับสมัครนักเรียน และข่าวสารจากแผนก</p></div></section>
<section class="py-5"><div class="container">
    <form method="GET" action="/news" class="row g-2 mb-4 bg-white p-3 rounded-4 border shadow-sm">
        <div class="col-md-6"><input type="text" name="q" class="form-control form-control-sm" placeholder="ค้นหาข่าว..." value="${e(search)}"></div>
        <div class="col-md-4"><select name="category" class="form-select form-select-sm"><option value="">ทุกหมวดหมู่</option>${categories.map(c => `<option value="${e(c)}" ${category === c ? 'selected' : ''}>${e(c)}</option>`).join('')}</select></div>
        <div class="col-md-2 d-grid"><button type="submit" class="btn btn-cd-primary btn-sm"><i class="bi bi-search me-1"></i>ค้นหา</button></div>
    </form>
    ${newsList.length === 0 ? '<div class="alert alert-info">ไม่พบข่าวประชาสัมพันธ์ที่ตรงกับเงื่อนไข</div>' : `
    <div class="row g-4">
        ${newsList.map(item => `
        <div class="col-md-6 col-lg-4">
            <article class="cd-card h-100 d-flex flex-column">
                <img src="${e(item.image_url || 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80')}" alt="${e(item.title)}" class="cd-card-img">
                <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge cd-badge-category">${e(item.category)}</span>
                        <small class="text-muted" style="font-size:0.78rem;"><i class="bi bi-eye me-1"></i>${Number(item.views)}</small>
                    </div>
                    <h6 class="fw-bold mb-2 line-clamp-2">${e(item.title)}</h6>
                    <p class="text-muted small flex-grow-1 line-clamp-3">${e(item.summary)}</p>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted" style="font-size:0.78rem;">${formatDateTh(item.published_at)}</small>
                        <a href="/news-detail?id=${Number(item.id)}" class="btn btn-cd-primary btn-sm">อ่านต่อ</a>
                    </div>
                </div>
            </article>
        </div>`).join('')}
    </div>`}
</div></section>`;
    return publicLayout({ title: 'ข่าวประชาสัมพันธ์', activePath: '/news', isDemo, contactInfo, content });
}

function renderNewsDetail({ news, isDemo, contactInfo }) {
    const content = `
<section class="py-5"><div class="container" style="max-width: 920px;">
    <div class="mb-3"><a href="/news" class="btn btn-outline-secondary btn-sm rounded-3"><i class="bi bi-arrow-left me-1"></i>กลับหน้าข่าวประชาสัมพันธ์</a></div>
    ${!news ? '<div class="alert alert-warning">ไม่พบข่าวประชาสัมพันธ์ที่คุณต้องการ</div>' : `
    <article class="cd-card p-4 p-lg-5">
        <div class="mb-3 d-flex flex-wrap align-items-center gap-3 small">
            <span class="badge cd-badge-category">${e(news.category)}</span>
            <span class="text-muted"><i class="bi bi-calendar3 me-1"></i>${formatDateTh(news.published_at)}</span>
            <span class="text-muted"><i class="bi bi-person me-1"></i>${e(news.author_name || 'ผู้ดูแลระบบ')}</span>
            <span class="text-muted"><i class="bi bi-eye me-1"></i>${Number(news.views)} ครั้ง</span>
        </div>
        <h2 class="fw-bold text-primary mb-4">${e(news.title)}</h2>
        ${news.image_url ? `<img src="${e(news.image_url)}" alt="${e(news.title)}" class="img-fluid rounded-4 mb-4 w-100" style="max-height:420px;object-fit:cover;">` : ''}
        <div class="fs-6 text-secondary mb-3">${e(news.summary)}</div>
        <hr>
        <div class="fs-6 lh-lg">${sanitizeRichText(news.content)}</div>
    </article>`}
</div></section>`;
    return publicLayout({ title: news ? news.title : 'ไม่พบข่าว', activePath: '/news', isDemo, contactInfo, content });
}

function renderGallery({ activities, images, isDemo, contactInfo }) {
    const content = `
<section class="cd-page-header"><div class="container"><h2 class="fw-bold mb-1">กิจกรรมและภาพถ่าย</h2><p class="mb-0 small opacity-85">อัลบั้มภาพกิจกรรม โครงการ และบรรยากาศการเรียนรู้ของนักศึกษา</p></div></section>
<section class="py-5"><div class="container">
    ${activities.map(act => {
        const album = images.filter(img => Number(img.activity_id) === Number(act.id));
        return `
        <div class="cd-card p-4 mb-4">
            <span class="badge bg-warning text-dark mb-2"><i class="bi bi-calendar-event me-1"></i>${formatDateTh(act.activity_date)}</span>
            <h5 class="fw-bold text-primary mb-1">${e(act.title)}</h5>
            <p class="text-muted small mb-3">${e(act.description)}</p>
            <div class="row g-3">
                ${(album.length > 0 ? album : [{ image_url: act.cover_url, caption: act.title }]).map(img => `
                <div class="col-sm-6 col-md-4">
                    <div class="border rounded-3 overflow-hidden h-100 bg-light">
                        <img src="${e(img.image_url)}" alt="${e(img.caption || act.title)}" class="w-100" style="height:190px;object-fit:cover;">
                        ${img.caption ? `<div class="p-2 small text-muted">${e(img.caption)}</div>` : ''}
                    </div>
                </div>`).join('')}
            </div>
        </div>`;
    }).join('')}
</div></section>`;
    return publicLayout({ title: 'กิจกรรมและภาพถ่าย', activePath: '/gallery', isDemo, contactInfo, content });
}

function renderFaq({ faqs, isDemo, contactInfo }) {
    const content = `
<section class="cd-page-header"><div class="container"><h2 class="fw-bold mb-1">คำถามที่พบบ่อย (FAQ)</h2><p class="mb-0 small opacity-85">รวมคำถาม-คำตอบเกี่ยวกับการสมัครเรียน หลักสูตร และการเรียนการสอน</p></div></section>
<section class="py-5"><div class="container" style="max-width: 860px;">
    <div class="accordion" id="faqAccordion">
        ${faqs.map((f, idx) => `
        <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
            <h2 class="accordion-header">
                <button class="accordion-button ${idx === 0 ? '' : 'collapsed'} fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq${Number(f.id)}">
                    <span class="badge cd-badge-category me-2">${e(f.category)}</span> ${e(f.question)}
                </button>
            </h2>
            <div id="faq${Number(f.id)}" class="accordion-collapse collapse ${idx === 0 ? 'show' : ''}" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-secondary small">${nl2br(e(f.answer))}</div>
            </div>
        </div>`).join('')}
    </div>
</div></section>`;
    return publicLayout({ title: 'คำถามที่พบบ่อย', activePath: '/faq', isDemo, contactInfo, content });
}

function renderContact({ msg, type, isDemo, contactInfo }) {
    const alertHtml = msg ? `<div class="alert alert-${e(type || 'info')} alert-dismissible fade show rounded-3">${e(msg)}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>` : '';
    const content = `
<section class="cd-page-header"><div class="container"><h2 class="fw-bold mb-1">ติดต่อเรา</h2><p class="mb-0 small opacity-85">ที่อยู่ ช่องทางติดต่อ แผนที่ตั้ง และแบบฟอร์มสอบถาม</p></div></section>
<section class="py-5"><div class="container">
    ${alertHtml}
    <div class="row g-4 mb-4">
        <div class="col-lg-5"><div class="cd-card p-4 h-100"><h5 class="fw-bold text-primary mb-4">ข้อมูลการติดต่อ</h5>
            <div class="d-grid gap-3">
                <div class="d-flex gap-3"><span class="cd-icon-box flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></span><div><div class="fw-semibold small">ที่อยู่แผนก</div><div class="small text-muted">${e(contactInfo.address)}</div></div></div>
                <div class="d-flex gap-3"><span class="cd-icon-box flex-shrink-0"><i class="bi bi-telephone-fill"></i></span><div><div class="fw-semibold small">โทรศัพท์</div><div class="small text-muted">${e(contactInfo.phone)}</div></div></div>
                <div class="d-flex gap-3"><span class="cd-icon-box flex-shrink-0"><i class="bi bi-envelope-fill"></i></span><div><div class="fw-semibold small">อีเมล</div><div class="small text-muted">${e(contactInfo.email)}</div></div></div>
                ${contactInfo.other_channels ? `<div class="d-flex gap-3"><span class="cd-icon-box flex-shrink-0"><i class="bi bi-share-fill"></i></span><div><div class="fw-semibold small">ช่องทางติดต่ออื่นๆ</div><div class="small text-muted">${e(contactInfo.other_channels)}</div></div></div>` : ''}
            </div>
        </div></div>
        <div class="col-lg-7"><div class="cd-card p-4"><h5 class="fw-bold text-primary mb-3">ส่งข้อความถึงแผนก</h5>
            <form action="/contact" method="POST" class="needs-validation" novalidate>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label fw-semibold small">ชื่อ-นามสกุล *</label><input type="text" name="sender_name" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label fw-semibold small">อีเมล *</label><input type="email" name="sender_email" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label fw-semibold small">เบอร์โทรศัพท์</label><input type="text" name="phone" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label fw-semibold small">หัวข้อติดต่อ *</label><input type="text" name="subject" class="form-control" required></div>
                    <div class="col-12"><label class="form-label fw-semibold small">ข้อความ *</label><textarea name="message" rows="4" class="form-control" required></textarea></div>
                    <div class="col-12"><button type="submit" class="btn btn-cd-accent btn-sm px-4"><i class="bi bi-send-fill me-2"></i>ส่งข้อความ</button></div>
                </div>
            </form>
        </div></div>
    </div>
    <div class="cd-card p-3">
        <h6 class="fw-bold text-primary mb-3 px-2"><i class="bi bi-map me-2"></i>แผนที่ตั้งแผนก</h6>
        <div class="ratio ratio-21x9 rounded-3 overflow-hidden">
            <iframe src="${e(contactInfo.map_embed_url)}" style="border:0;" allowfullscreen loading="lazy"></iframe>
        </div>
    </div>
</div></section>`;
    return publicLayout({ title: 'ติดต่อเรา', activePath: '/contact', isDemo, contactInfo, content });
}

function adminLayout({ title, activePath, admin, msg, type, content }) {
    const items = [
        { href: '/admin', icon: 'bi-speedometer2', label: 'Dashboard' },
        { href: '/admin/news', icon: 'bi-newspaper', label: 'จัดการข่าวประชาสัมพันธ์' },
        { href: '/admin/teachers', icon: 'bi-people', label: 'จัดการบุคลากร (10)' },
        { href: '/admin/curriculum', icon: 'bi-journal-bookmark', label: 'จัดการหลักสูตร' },
        { href: '/admin/activities', icon: 'bi-images', label: 'จัดการกิจกรรม/อัลบั้ม' },
        { href: '/admin/banners', icon: 'bi-easel', label: 'จัดการแบนเนอร์' },
        { href: '/admin/contact-info', icon: 'bi-geo-alt', label: 'จัดการข้อมูลติดต่อ' },
        { href: '/admin/faqs', icon: 'bi-question-circle', label: 'จัดการคำถาม FAQ' },
        { href: '/admin/admins', icon: 'bi-person-gear', label: 'จัดการบัญชีผู้ดูแล' },
    ];
    return `<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>${e(title)} | Admin ${e(SITE_NAME)}</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid"><div class="row">
    <aside class="col-lg-3 col-xl-2 admin-sidebar p-3 d-flex flex-column">
        <a href="/admin" class="d-flex align-items-center gap-2 text-white text-decoration-none mb-4 px-2 pt-2">
            <span class="cd-brand-badge"><i class="bi bi-shield-check"></i></span>
            <div><div class="fw-bold lh-1">Admin Panel</div><small class="text-warning">${e(SITE_NAME)}</small></div>
        </a>
        <ul class="nav flex-column flex-grow-1 small">
            ${items.map(i => `<li class="nav-item"><a class="nav-link ${activePath === i.href ? 'active' : ''}" href="${i.href}"><i class="bi ${i.icon} me-2"></i>${i.label}</a></li>`).join('')}
        </ul>
        <hr class="border-light border-opacity-25">
        <div class="px-2 pb-2 d-grid gap-2">
            <a href="/" target="_blank" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-up-right me-1"></i>ดูหน้าเว็บไซต์</a>
            <a href="/admin/logout" class="btn btn-cd-accent btn-sm"><i class="bi bi-box-arrow-right me-1"></i>ออกจากระบบ</a>
        </div>
    </aside>
    <div class="col-lg-9 col-xl-10 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
            <h4 class="fw-bold text-primary mb-0">${e(title)}</h4>
            <div class="small text-muted"><i class="bi bi-person-circle me-1 text-primary"></i>${e(admin.full_name)}</div>
        </div>
        ${msg ? `<div class="alert alert-${e(type || 'info')} alert-dismissible fade show">${e(msg)}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>` : ''}
        ${content}
    </div>
</div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/main.js"></script>
</body></html>`;
}

function renderAdminLogin({ msg, error }) {
    return `<!DOCTYPE html>
<html lang="th"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>เข้าสู่ระบบผู้ดูแล | ${e(SITE_NAME)}</title>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
<div class="container" style="max-width:420px;">
    <div class="cd-card p-4 p-md-5">
        <div class="text-center mb-4"><span class="cd-brand-badge mb-3"><i class="bi bi-shield-lock-fill"></i></span><h4 class="fw-bold text-primary mb-1">เข้าสู่ระบบผู้ดูแลเว็บไซต์</h4><p class="small text-muted mb-0">${e(SITE_NAME)}</p></div>
        ${msg ? `<div class="alert alert-warning small">${e(msg)}</div>` : ''}
        ${error ? `<div class="alert alert-danger small">${e(error)}</div>` : ''}
        <form method="POST" action="/admin/login" class="needs-validation" novalidate>
            <div class="mb-3"><label class="form-label fw-semibold small">ชื่อผู้ใช้</label><input type="text" name="username" class="form-control" required autofocus></div>
            <div class="mb-4"><label class="form-label fw-semibold small">รหัสผ่าน</label><input type="password" name="password" class="form-control" required></div>
            <div class="d-grid gap-2"><button type="submit" class="btn btn-cd-primary">เข้าสู่ระบบ</button><a href="/" class="btn btn-outline-secondary btn-sm">กลับหน้าแรกเว็บไซต์</a></div>
        </form>
    </div>
</div></body></html>`;
}

function nl2br(str) {
    return str.replace(/\n/g, '<br>');
}

module.exports = {
    renderHome,
    renderAbout,
    renderCurriculum,
    renderTeachers,
    renderNews,
    renderNewsDetail,
    renderGallery,
    renderFaq,
    renderContact,
    adminLayout,
    renderAdminLogin,
    e,
    formatDateTh,
};
