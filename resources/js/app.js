// Navbar mobile
document.getElementById('nav-toggle')?.addEventListener('click', () => {
    document.getElementById('nav-menu')?.classList.toggle('hidden');
});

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
document.querySelectorAll('.gallery-thumb').forEach((thumb) => {
    thumb.addEventListener('click', () => {
        const main = document.querySelector('#main-visual img');
        if (main) main.src = thumb.src;
    });
});
