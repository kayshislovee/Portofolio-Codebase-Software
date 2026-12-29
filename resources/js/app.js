import Lenis from 'lenis';
import 'lenis/dist/lenis.css';

// Scroll halus Lenis (diisi di bawah, null bila reduced motion)
let lenis = null;

// Preloader: progres halus mengikuti waktu minimum, lalu tirai terangkat
const loader = document.getElementById('page-loader');
if (loader) {
    let seen = false;
    try { seen = sessionStorage.getItem('cb-loaded') === '1'; } catch (e) { /* abaikan */ }
    const loaderReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (seen || loaderReduced) {
        loader.remove();
    } else {
        const bar = loader.querySelector('.page-loader-bar span');
        const pct = loader.querySelector('.page-loader-pct');
        const startedAt = performance.now();
        const MIN_MS = 850;
        const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);
        let raf = null;
        let loaded = document.readyState === 'complete';
        let finished = false;

        const finish = () => {
            if (finished) return;
            finished = true;
            if (raf !== null) cancelAnimationFrame(raf);
            if (bar) bar.style.width = '100%';
            if (pct) pct.textContent = '100%';
            window.setTimeout(() => {
                loader.classList.add('is-done');
                document.documentElement.style.overflow = '';
                lenis?.start();
                try { sessionStorage.setItem('cb-loaded', '1'); } catch (e) { /* abaikan */ }
                window.setTimeout(() => loader.remove(), 850);
            }, 120);
        };

        const render = (now) => {
            const elapsed = now - startedAt;
            const t = Math.min(elapsed / MIN_MS, 1);
            const value = 6 + 82 * easeOutCubic(t);
            if (bar) bar.style.width = value.toFixed(1) + '%';
            if (pct) pct.textContent = Math.round(value) + '%';
            if (loaded && t >= 1) {
                finish();
                return;
            }
            raf = requestAnimationFrame(render);
        };

        document.documentElement.style.overflow = 'hidden';
        raf = requestAnimationFrame(render);
        if (!loaded) window.addEventListener('load', () => { loaded = true; }, { once: true });
        window.setTimeout(() => { loaded = true; }, 2000); // batas maksimal
    }
}

// Scroll halus ala Lenis: lerp 0.08 sedikit lebih lambat dari referensi (0.1)
if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    lenis = new Lenis({ lerp: 0.08, smoothWheel: true });
    document.documentElement.style.scrollBehavior = 'auto';
    // Track horizontal (dokumentasi & produk lainnya) sengaja TIDAK diberi
    // data-lenis-prevent agar wheel vertikal tetap men-scroll halaman;
    // geser horizontalnya tetap lewat drag, swipe, dan tombol.
    document.querySelector('#mobile-sidebar nav')?.setAttribute('data-lenis-prevent', '');
    const rafLoop = (time) => {
        lenis.raf(time);
        requestAnimationFrame(rafLoop);
    };
    requestAnimationFrame(rafLoop);
    if (loader && document.contains(loader)) lenis.stop();
}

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
    if (lenis) {
        if (open) lenis.stop();
        else if (!document.getElementById('page-loader')) lenis.start();
    }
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
        }, { threshold: [0, 0.12], rootMargin: '0px 0px -8% 0px' });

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

// Carousel geser ke samping (tombol + drag mouse + swipe native)
const initCarousel = (trackId, prevId, nextId) => {
    const track = document.getElementById(trackId);
    if (!track) return;

    const prev = document.getElementById(prevId);
    const next = document.getElementById(nextId);

    const step = () => {
        const first = track.firstElementChild;
        return first ? first.getBoundingClientRect().width + 16 : 320;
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

    let pressed = false;
    let dragging = false;
    let suppressClick = false;
    let startX = 0;
    let startScroll = 0;

    track.addEventListener('pointerdown', (event) => {
        if (event.pointerType === 'touch') return; // swipe native sudah cukup
        pressed = true;
        startX = event.clientX;
        startScroll = track.scrollLeft;
    });
    track.addEventListener('pointermove', (event) => {
        if (!pressed || event.pointerType === 'touch') return;
        if (!dragging) {
            // Gerakan kecil = klik biasa: jangan tangkap pointer, biarkan link bekerja
            if (Math.abs(event.clientX - startX) <= 6) return;
            dragging = true;
            track.classList.add('is-dragging');
            try { track.setPointerCapture(event.pointerId); } catch (e) { /* abaikan */ }
        }
        track.scrollLeft = startScroll - (event.clientX - startX);
    });
    const stopDrag = () => {
        if (dragging) suppressClick = true;
        pressed = false;
        dragging = false;
        track.classList.remove('is-dragging');
    };
    track.addEventListener('pointerup', stopDrag);
    track.addEventListener('pointercancel', stopDrag);
    track.addEventListener('pointerleave', stopDrag);
    // Setelah drag selesai, klik berikutnya yang muncul adalah sisa drag — batalkan
    track.addEventListener('click', (event) => {
        if (!suppressClick) return;
        suppressClick = false;
        event.preventDefault();
        event.stopPropagation();
    }, true);
};

initCarousel('doc-track', 'doc-prev', 'doc-next');
initCarousel('other-track', 'other-prev', 'other-next');

// Scroll halus dengan durasi yang bisa diatur (lebih lambat dari bawaan browser)
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

let scrollFrame = null;
const stopSmoothScroll = () => {
    if (scrollFrame !== null) {
        cancelAnimationFrame(scrollFrame);
        scrollFrame = null;
        document.documentElement.style.scrollBehavior = '';
    }
};
['wheel', 'touchstart'].forEach((ev) => window.addEventListener(ev, stopSmoothScroll, { passive: true }));
window.addEventListener('keydown', (event) => {
    if (['ArrowDown', 'ArrowUp', 'PageDown', 'PageUp', ' ', 'Home', 'End'].includes(event.key)) stopSmoothScroll();
}, { passive: true });

const smoothScrollTo = (targetY) => {
    stopSmoothScroll();
    const root = document.documentElement;
    const previousBehavior = root.style.scrollBehavior;
    root.style.scrollBehavior = 'auto'; // cegah smooth bawaan menumpuk
    const startY = window.scrollY;
    const distance = targetY - startY;
    if (Math.abs(distance) < 1) { root.style.scrollBehavior = previousBehavior; return; }
    // Durasi mengikuti jarak: dekat cepat, jauh lebih lambat dan tetap lembut
    const duration = Math.min(1250, Math.max(550, 550 + Math.abs(distance) * 0.28));
    const startTime = performance.now();
    const ease = (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);
    const step = (now) => {
        const progress = Math.min((now - startTime) / duration, 1);
        window.scrollTo(0, startY + distance * ease(progress));
        if (progress < 1) {
            scrollFrame = requestAnimationFrame(step);
        } else {
            scrollFrame = null;
            root.style.scrollBehavior = previousBehavior;
        }
    };
    scrollFrame = requestAnimationFrame(step);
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
        else if (lenis) lenis.scrollTo(target, { offset: -80, duration: 1.4 });
        else smoothScrollTo(top);
        history.pushState(null, '', url.hash);
    });
});

// Saat halaman dikembalikan dari bfcache (tombol back browser), bersihkan state transisi
window.addEventListener('pageshow', () => {
    leavingPage = false;
    document.body.classList.remove('is-leaving');
});

// Transisi keluar sebelum pindah halaman
let leavingPage = false;
document.addEventListener('click', (event) => {
    if (leavingPage || prefersReducedMotion || event.defaultPrevented || event.button !== 0) return;
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    const link = event.target.closest('a[href]');
    if (!link || link.target === '_blank' || link.hasAttribute('download')) return;
    let url;
    try { url = new URL(link.getAttribute('href'), location.href); } catch (e) { return; }
    if (url.origin !== location.origin) return;
    if (url.pathname === location.pathname && url.hash) return;
    if (url.pathname.startsWith('/locale/')) return;
    event.preventDefault();
    leavingPage = true;
    document.body.classList.add('is-leaving');
    window.setTimeout(() => { location.href = url.href; }, 220);
});

// Bayangan header muncul setelah halaman di-scroll
const siteHeader = document.querySelector('.site-header');
if (siteHeader) {
    let ticking = false;
    const onScroll = () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            siteHeader.classList.toggle('is-scrolled', window.scrollY > 8);
            ticking = false;
        });
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

// Tilt 3D mengikuti kursor dengan interpolasi (lerp) agar benar-benar halus.
// Hanya untuk mouse (hover) dan dimatikan bila pengguna memilih reduced motion.
const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
if (finePointer && !prefersReducedMotion) {
    document.querySelectorAll('.product-card, .tilt-3d').forEach((el) => {
        const isCard = el.classList.contains('product-card');
        const maxDeg = isCard ? 3.2 : 2.2;
        let raf = null;
        let hovering = false;
        let rect = null;
        let tx = 0; let ty = 0; let tz = 0;
        let cx = 0; let cy = 0; let cz = 0;

        const render = () => {
            cx += (tx - cx) * 0.09;
            cy += (ty - cy) * 0.09;
            cz += (tz - cz) * 0.09;
            const settled = Math.abs(tx - cx) < 0.01 && Math.abs(ty - cy) < 0.01 && Math.abs(tz - cz) < 0.05;
            if (settled && !hovering) {
                el.style.transform = '';
                el.style.removeProperty('--px');
                el.style.removeProperty('--py');
                el.classList.remove('is-tilting');
                raf = null;
                return;
            }
            el.style.transform = `perspective(1000px) translateY(${cz.toFixed(2)}px) rotateX(${(-cy * maxDeg).toFixed(3)}deg) rotateY(${(cx * maxDeg).toFixed(3)}deg)`;
            if (isCard) {
                el.style.setProperty('--px', cx.toFixed(3));
                el.style.setProperty('--py', cy.toFixed(3));
            }
            raf = requestAnimationFrame(render);
        };
        const kick = () => {
            if (raf === null) {
                el.classList.add('is-tilting');
                raf = requestAnimationFrame(render);
            }
        };

        el.addEventListener('pointerenter', () => {
            hovering = true;
            rect = el.getBoundingClientRect();
            tz = isCard ? -3 : -1.5;
            kick();
        });
        el.addEventListener('pointermove', (event) => {
            if (event.pointerType !== 'mouse' || !rect) return;
            tx = (event.clientX - rect.left) / rect.width - 0.5;
            ty = (event.clientY - rect.top) / rect.height - 0.5;
            kick();
        });
        el.addEventListener('pointerleave', () => {
            hovering = false;
            tx = 0; ty = 0; tz = 0;
            rect = null;
            kick();
        });
    });
}
