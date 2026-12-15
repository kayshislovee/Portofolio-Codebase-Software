<section id="why" class="py-16">
    <div class="mx-auto max-w-6xl px-4">
        <h2 class="text-3xl font-bold">Mengapa Memilih Kami</h2>
        <p class="mt-2 text-gray-600">Keunggulan, kompetensi teknologi, nilai &amp; kualitas.</p>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (['Tim berpengalaman' => 'Dikerjakan engineer dengan rekam jejak proyek nyata.', 'Teknologi modern' => 'Stack terbaru yang mudah dirawat dan dikembangkan.', 'Kualitas terjaga' => 'Proses QA dan code review di setiap rilis.', 'Dukungan purna jual' => 'Pendampingan setelah produk berjalan.'] as $title => $text)
                <div class="rounded-lg border border-gray-300 bg-gray-50 p-5">
                    <p class="flex items-center gap-2 font-semibold"><span class="text-brand">✓</span> {{ $title }}</p>
                    <p class="mt-1 text-sm text-gray-600">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
