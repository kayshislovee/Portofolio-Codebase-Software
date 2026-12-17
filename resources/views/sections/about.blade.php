<section id="about" class="border-y border-blue-100 bg-blue-50/50 py-16">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 md:grid-cols-[1fr_1.4fr]">
        <div class="reveal">
            <div class="overflow-hidden rounded-lg border border-blue-100 bg-white">
                <img src="{{ asset('images/tentang.webp') }}" alt="Tim Codebase Digital Solutions" class="aspect-[4/3] w-full object-cover">
            </div>
        </div>
        <div>
            <h2 class="reveal text-3xl font-bold tracking-tight">Tentang Kami</h2>
            <p class="reveal reveal-d1 mt-3 text-slate-600">
                Codebase Digital Solutions adalah software house di Bali yang merancang dan mengembangkan solusi digital komprehensif,
                mulai dari website, aplikasi mobile, hingga sistem bisnis terintegrasi. Selama beroperasi, kami telah dipercaya oleh lebih dari 25 mitra bisnis, meluncurkan 10+ aplikasi sukses,
                dan memiliki tim ahli dengan pengalaman lebih dari 5 tahun di industri teknologi.
                Melalui pendekatan arsitektur kode yang bersih dan desain UI/UX intuitif, kami memastikan setiap produk mampu mempercepat pertumbuhan bisnis Anda secara relevan dan terukur.
            </p>
            <div class="mt-6 grid gap-3 sm:grid-cols-3">
                @php
                    $cards = [
                        ['Bidang usaha', 'Pengembangan software & aplikasi.', 'M4 8h16v11H4zM9 8V5h6v3M4 13h16'],
                        ['Fokus produk', 'Produk digital siap pakai & custom.', 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                        ['Visi singkat', 'Menjadi mitra teknologi terpercaya.', 'M12 3l2.2 4.6 5 .7-3.6 3.5.9 5-4.5-2.4L7.5 17l.9-5L4.8 8.3l5-.7L12 3z'],
                    ];
                @endphp
                @foreach ($cards as [$title, $text, $path])
                    <div class="lift reveal reveal-d{{ $loop->iteration }} rounded-lg border border-blue-100 bg-white p-4">
                        <span class="icon-tile mb-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $path }}"/></svg>
                        </span>
                        <p class="font-semibold">{{ $title }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
