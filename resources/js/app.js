// Sidebar mobile
const sidebar = document.getElementById('mobile-sidebar');
const sidebarToggle = document.getElementById('nav-toggle');
const sidebarClose = document.getElementById('sidebar-close');
const sidebarOverlay = document.getElementById('sidebar-overlay');

const setSidebar = (open) => {
    if (!sidebar) return;
    sidebar.classList.toggle('is-open', open);
    sidebar.setAttribute('aria-hidden', String(!open));
    sidebar.inert = !open;
    sidebarToggle?.setAttribute('aria-expanded', String(open));
    document.documentElement.style.overflow = open ? 'hidden' : '';
};

sidebarToggle?.addEventListener('click', () => setSidebar(true));
sidebarClose?.addEventListener('click', () => setSidebar(false));
sidebarOverlay?.addEventListener('click', () => setSidebar(false));
sidebar?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setSidebar(false)));
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && sidebar?.classList.contains('is-open')) setSidebar(false);
});

// Munculkan elemen saat masuk ke viewport
const revealTargets = document.querySelectorAll('.reveal');
if (revealTargets.length) {
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });

        revealTargets.forEach((el) => observer.observe(el));
    } else {
        revealTargets.forEach((el) => el.classList.add('is-visible'));
    }
}

// Filter produk: platform (pill) + kategori (dropdown) dipakai bersamaan
const grid = document.getElementById('product-grid');
if (grid) {
    const cards = [...grid.querySelectorAll('.product-card')];
    const pills = [...document.querySelectorAll('.platform-pill')];
    const select = document.getElementById('category-filter');
    const empty = document.getElementById('product-empty');
    let platform = 'all';

    const apply = () => {
        const category = select.value;
        let visible = 0;
        cards.forEach((card) => {
            const okPlatform = platform === 'all' || card.dataset.platforms.split(',').includes(platform);
            const okCategory = category === 'all' || card.dataset.category === category;
            const show = okPlatform && okCategory;
            card.classList.toggle('hidden', !show);
            if (show) visible++;
        });
        empty.classList.toggle('hidden', visible > 0);
    };

    pills.forEach((pill) => {
        pill.addEventListener('click', () => {
            platform = pill.dataset.platform;
            pills.forEach((p) => {
                const active = p === pill;
                p.classList.toggle('btn-dark', active);
                p.classList.toggle('btn-outline', !active);
            });
            apply();
        });
    });
    select.addEventListener('change', apply);
}

// Galeri: klik thumbnail untuk mengganti gambar utama
const thumbs = [...document.querySelectorAll('.gallery-thumb')].filter((t) => t.dataset.image);
if (thumbs.length) {
    thumbs[0].classList.add('is-active');
    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            const main = document.querySelector('#main-visual img');
            if (main) {
                main.style.opacity = '0';
                window.setTimeout(() => {
                    main.src = thumb.dataset.image;
                    main.style.opacity = '1';
                }, 160);
            }
            thumbs.forEach((t) => t.classList.remove('is-active'));
            thumb.classList.add('is-active');
        });
    });
}

// Dokumentasi: geser frame ke kiri/kanan (tombol + drag mouse + swipe native)
const track = document.getElementById('doc-track');
if (track) {
    const prev = document.getElementById('doc-prev');
    const next = document.getElementById('doc-next');

    const step = () => {
        const slide = track.querySelector('.doc-slide');
        return slide ? slide.getBoundingClientRect().width + 16 : 320;
    };
    const updateButtons = () => {
        if (prev) prev.disabled = track.scrollLeft <= 2;
        if (next) next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
    };

    prev?.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
    next?.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
    track.addEventListener('scroll', updateButtons, { passive: true });
    window.addEventListener('resize', updateButtons);
    updateButtons();

    let dragging = false;
    let startX = 0;
    let startScroll = 0;

    track.addEventListener('pointerdown', (event) => {
        if (event.pointerType === 'touch') return; // swipe native sudah cukup
        dragging = true;
        startX = event.clientX;
        startScroll = track.scrollLeft;
        track.classList.add('is-dragging');
        try { track.setPointerCapture(event.pointerId); } catch (e) { /* abaikan */ }
    });
    track.addEventListener('pointermove', (event) => {
        if (!dragging) return;
        track.scrollLeft = startScroll - (event.clientX - startX);
    });
    const stopDrag = () => {
        dragging = false;
        track.classList.remove('is-dragging');
    };
    track.addEventListener('pointerup', stopDrag);
    track.addEventListener('pointercancel', stopDrag);
    track.addEventListener('pointerleave', stopDrag);
}

// Scroll halus dengan durasi yang bisa diatur (lebih lambat dari bawaan browser)
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const smoothScrollTo = (targetY, duration = 900) => {
    const root = document.documentElement;
    const previousBehavior = root.style.scrollBehavior;
    root.style.scrollBehavior = 'auto'; // cegah smooth bawaan menumpuk
    const startY = window.scrollY;
    const distance = targetY - startY;
    if (Math.abs(distance) < 1) { root.style.scrollBehavior = previousBehavior; return; }
    const startTime = performance.now();
    const ease = (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);
    const step = (now) => {
        const progress = Math.min((now - startTime) / duration, 1);
        window.scrollTo(0, startY + distance * ease(progress));
        if (progress < 1) requestAnimationFrame(step);
        else root.style.scrollBehavior = previousBehavior;
    };
    requestAnimationFrame(step);
};

document.querySelectorAll('a[href*="#"]').forEach((link) => {
    let url;
    try { url = new URL(link.getAttribute('href'), location.href); } catch (e) { return; }
    if (url.origin !== location.origin || url.pathname !== location.pathname || !url.hash) return;
    const target = document.getElementById(url.hash.slice(1));
    if (!target) return;

    link.addEventListener('click', (event) => {
        event.preventDefault();
        const top = target.getBoundingClientRect().top + window.scrollY - 80;
        if (prefersReducedMotion) window.scrollTo(0, top);
        else smoothScrollTo(top, 900);
        history.pushState(null, '', url.hash);
    });
});
