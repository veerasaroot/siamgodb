// Live search — ค้นหาแบบ AJAX แสดงผลอัตโนมัติ พร้อม pagination และ back/forward
function initLiveSearch(form) {
    const target = document.querySelector(form.dataset.target);
    if (!target) return;

    const spinner = form.querySelector('[data-search-spinner]');
    const formPath = new URL(form.action, window.location.origin).pathname;
    let timer;
    let controller;

    const setLoading = (on) => {
        target.classList.toggle('opacity-40', on);
        target.classList.toggle('pointer-events-none', on);
        if (spinner) spinner.classList.toggle('hidden', !on);
    };

    async function load(url, push = true) {
        if (controller) controller.abort();
        controller = new AbortController();
        setLoading(true);
        try {
            const res = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: controller.signal,
            });
            target.innerHTML = await res.text();
            if (push) window.history.pushState({ liveSearch: form.dataset.target }, '', url);
        } catch (e) {
            if (e.name !== 'AbortError') console.error(e);
        } finally {
            setLoading(false);
        }
    }

    function currentUrl() {
        const params = new URLSearchParams(new FormData(form));
        for (const [k, v] of [...params.entries()]) {
            if (v === '') params.delete(k);
        }
        const qs = params.toString();
        return form.action + (qs ? '?' + qs : '');
    }

    const run = (push = true) => load(currentUrl(), push);

    // พิมพ์แล้วค้นหาอัตโนมัติ (debounce)
    form.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(run, 300);
    });
    // เปลี่ยน dropdown → ค้นหาทันที
    form.addEventListener('change', (e) => {
        if (e.target.tagName === 'SELECT') {
            clearTimeout(timer);
            run();
        }
    });
    // กดปุ่มค้นหา/Enter → ค้นหาทันทีโดยไม่รีโหลดหน้า
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        clearTimeout(timer);
        run();
    });

    // ปุ่มล้าง
    form.querySelectorAll('[data-clear-search]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            form.querySelectorAll('input, select').forEach((el) => {
                if (el.type !== 'submit' && el.type !== 'button') el.value = '';
            });
            run();
        });
    });

    // แบ่งหน้าแบบ AJAX (จับเฉพาะลิงก์ที่ path เดียวกับฟอร์ม เช่น ?page=2)
    target.addEventListener('click', (e) => {
        const a = e.target.closest('a[href]');
        if (!a) return;
        const url = new URL(a.href, window.location.origin);
        if (url.pathname === formPath) {
            e.preventDefault();
            load(a.href);
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });

    // ปุ่ม back/forward ของเบราว์เซอร์
    window.addEventListener('popstate', (e) => {
        if (e.state && e.state.liveSearch === form.dataset.target) {
            load(window.location.href, false);
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[data-live-search]').forEach(initLiveSearch);
});
