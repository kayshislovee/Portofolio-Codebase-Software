<section id="about" class="border-y border-dashed border-gray-300 bg-gray-50 py-16">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 md:grid-cols-[1fr_1.4fr]">
        <div class="flex aspect-[4/3] items-center justify-center rounded-xl bg-gradient-to-br from-gray-200 to-blue-100 text-sm text-gray-500">
            Foto / ilustrasi tim
        </div>
        <div>
            <h2 class="text-3xl font-bold">Tentang Kami</h2>
            <p class="mt-2 text-gray-600">Codebase Digital Solutions adalah software house di Bali yang merancang dan mengembangkan solusi digital komprehensif,
                 mulai dari website, aplikasi mobile,
                 hingga sistem bisnis terintegrasi. Selama beroperasi, kami telah dipercaya oleh lebih dari 25 mitra bisnis, meluncurkan 10+ aplikasi sukses,
                 dan memiliki tim ahli dengan pengalaman lebih dari 5 tahun di industri teknologi.
                 Melalui pendekatan arsitektur kode yang bersih dan desain UI/UX intuitif, kami memastikan setiap produk mampu mempercepat pertumbuhan bisnis Anda secara relevan dan terukur.</p>
            <div class="mt-6 grid gap-3 sm:grid-cols-3">
                @foreach (['Bidang usaha' => 'Pengembangan software & aplikasi.', 'Fokus produk' => 'Produk digital siap pakai & custom.', 'Visi singkat' => 'Menjadi mitra teknologi terpercaya.'] as $title => $text)
                    <div class="rounded-lg border border-gray-300 bg-white p-4">
                        <p class="font-semibold">{{ $title }}</p>
                        <p class="mt-1 text-sm text-gray-600">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
