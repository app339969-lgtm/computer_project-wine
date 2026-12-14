const crypto = require('crypto');
const bcrypt = require('bcryptjs');

const SESSION_COOKIE = 'cd_admin_session';
const SESSION_SECRET = process.env.SESSION_SECRET || 'compdept-secret-key-change-in-prod';

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function sanitizeRichText(html) {
    if (!html) return '';
    return String(html).replace(/<script[\s\S]*?>[\s\S]*?<\/script>/gi, '');
}

function formatDateTh(dateInput) {
    if (!dateInput) return '-';
    const d = new Date(dateInput);
    if (Number.isNaN(d.getTime())) return escapeHtml(String(dateInput));
    const months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
    return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear() + 543}`;
}

function makeSlug(text) {
    const clean = String(text || '')
        .trim()
        .toLowerCase()
        .replace(/[^\p{L}\p{N}\s-]+/gu, '')
        .replace(/[\s-]+/g, '-')
        .replace(/^-+|-+$/g, '');
    return clean || `news-${Date.now()}`;
}

function signSession(payload) {
    const data = Buffer.from(JSON.stringify({ ...payload, exp: Date.now() + 86400000 })).toString('base64url');
    const sig = crypto.createHmac('sha256', SESSION_SECRET).update(data).digest('base64url');
    return `${data}.${sig}`;
}

function verifySession(token) {
    if (!token || !token.includes('.')) return null;
    const [data, sig] = token.split('.');
    const expected = crypto.createHmac('sha256', SESSION_SECRET).update(data).digest('base64url');
    if (sig.length !== expected.length) return null;
    if (!crypto.timingSafeEqual(Buffer.from(sig), Buffer.from(expected))) return null;
    try {
        const parsed = JSON.parse(Buffer.from(data, 'base64url').toString('utf8'));
        if (!parsed.exp || parsed.exp < Date.now()) return null;
        return parsed;
    } catch {
        return null;
    }
}

function getAdminFromReq(req) {
    return verifySession(req.cookies?.[SESSION_COOKIE]);
}

function requireAdmin(req, res, next) {
    const admin = getAdminFromReq(req);
    if (!admin) {
        return res.redirect('/admin/login?msg=' + encodeURIComponent('กรุณาเข้าสู่ระบบผู้ดูแลเว็บไซต์ก่อนใช้งาน'));
    }
    req.admin = admin;
    next();
}

function hashPassword(plain) {
    return bcrypt.hashSync(plain, 10);
}

function verifyPassword(plain, hash) {
    return bcrypt.compareSync(plain, hash);
}

module.exports = {
    SESSION_COOKIE,
    escapeHtml,
    sanitizeRichText,
    formatDateTh,
    makeSlug,
    signSession,
    verifySession,
    getAdminFromReq,
    requireAdmin,
    hashPassword,
    verifyPassword,
};
