(() => {
    const setupNavigation = () => {
        const header = document.querySelector('.site-header');
        const toggle = header?.querySelector('.nav-toggle');
        const nav = header?.querySelector('.site-nav');
        if (!header || !toggle || !nav) return;

        const mobile = window.matchMedia('(max-width: 760px)');
        const close = () => { nav.hidden = true; toggle.setAttribute('aria-expanded', 'false'); toggle.setAttribute('aria-label', 'Buka menu navigasi'); };
        const open = () => { nav.hidden = false; toggle.setAttribute('aria-expanded', 'true'); toggle.setAttribute('aria-label', 'Tutup menu navigasi'); };
        const sync = () => { if (mobile.matches) close(); else { nav.hidden = false; toggle.setAttribute('aria-expanded', 'false'); } };

        toggle.addEventListener('click', () => nav.hidden ? open() : close());
        nav.addEventListener('click', (event) => { if (event.target.closest('a')) close(); });
        document.addEventListener('click', (event) => { if (mobile.matches && !header.contains(event.target)) close(); });
        document.addEventListener('keydown', (event) => { if (event.key === 'Escape') close(); });
        mobile.addEventListener('change', sync);
        sync();
    };
    document.addEventListener('DOMContentLoaded', setupNavigation);
})();
