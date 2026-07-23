// แถบโหลดด้านบน + สปินเนอร์มุมบนขวา (สไตล์ Laracasts)
// ทำงานตอนเปลี่ยนหน้า (คลิกลิงก์/ส่งฟอร์ม) และตอนเรียก fetch (AJAX)

let bar, spinner, pending = 0, progress = 0, trickle = null, hideTimer = null;

function build() {
    bar = document.createElement('div');
    bar.id = 'siam-progress';

    spinner = document.createElement('div');
    spinner.id = 'siam-spinner';
    spinner.innerHTML = '<svg viewBox="0 0 50 50"><circle cx="25" cy="25" r="20"></circle></svg>';

    document.body.appendChild(bar);
    document.body.appendChild(spinner);
}

function setWidth(p) {
    progress = p;
    if (bar) {
        bar.style.opacity = '1';
        bar.style.width = (p * 100) + '%';
    }
}

function start() {
    pending++;
    if (pending > 1) return;

    clearTimeout(hideTimer);
    spinner?.classList.add('active');
    setWidth(0.08);

    clearInterval(trickle);
    trickle = setInterval(() => {
        if (progress < 0.9) setWidth(progress + (0.9 - progress) * 0.12);
    }, 300);
}

function done(force = false) {
    pending = force ? 0 : Math.max(0, pending - 1);
    if (pending > 0) return;

    clearInterval(trickle);
    setWidth(1);
    spinner?.classList.remove('active');

    hideTimer = setTimeout(() => {
        if (!bar) return;
        bar.style.opacity = '0';
        setTimeout(() => { if (bar && pending === 0) bar.style.width = '0'; }, 300);
    }, 250);
}

window.siamLoader = { start, done: () => done() };

// ครอบ fetch เพื่อให้ทุก AJAX (live search / autocomplete) แสดงแถบโหลดอัตโนมัติ
const nativeFetch = window.fetch.bind(window);
window.fetch = function (...args) {
    start();
    return nativeFetch(...args).finally(() => done());
};

// เริ่มแถบเมื่อคลิกลิงก์ที่จะเปลี่ยนหน้าจริง
function plainLeftClick(e) {
    return e.button === 0 && !e.metaKey && !e.ctrlKey && !e.shiftKey && !e.altKey;
}

document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href]');
    if (!a || !plainLeftClick(e)) return;
    if (a.hasAttribute('download') || (a.target && a.target !== '_self')) return;
    if (a.closest('[data-ajax-region]')) return; // ลิงก์ที่จัดการด้วย AJAX (เช่น แบ่งหน้า) — fetch ดูแลเอง

    const href = a.getAttribute('href') || '';
    if (href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return;

    try {
        const url = new URL(a.href, location.href);
        if (url.origin !== location.origin) return;
        if (url.href === location.href) return;
    } catch (_) { return; }

    start();
});

// เริ่มแถบเมื่อส่งฟอร์มที่จะเปลี่ยนหน้า
document.addEventListener('submit', (e) => {
    const f = e.target;
    if (f.hasAttribute('data-live-search')) return; // ค้นหาแบบ AJAX — fetch ดูแลเอง
    if (f.hasAttribute('data-confirm')) return;      // ถูกดักด้วยกล่องยืนยัน (SweetAlert) ก่อน
    start();
});

// ล้างสถานะเมื่อกลับมาหน้าเดิมด้วยปุ่ม back (bfcache)
window.addEventListener('pageshow', () => {
    clearInterval(trickle);
    pending = 0;
    if (bar) { bar.style.opacity = '0'; bar.style.width = '0'; }
    spinner?.classList.remove('active');
});

document.addEventListener('DOMContentLoaded', build);
