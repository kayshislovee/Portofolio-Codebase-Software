<section id="why" class="bg-blue-50/40 py-16">
    <div class="mx-auto max-w-6xl px-4">
        <div class="reveal flex items-center gap-3">
            <span class="icon-tile">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.2 4.6 5 .7-3.6 3.5.9 5-4.5-2.4L7.5 17l.9-5L4.8 8.3l5-.7L12 3z"/></svg>
            </span>
            <h2 class="text-3xl font-bold tracking-tight">Mengapa Memilih Kami</h2>
        </div>
        <p class="reveal reveal-d1 mt-3 text-slate-600">Keunggulan, kompetensi teknologi, nilai &amp; kualitas.</p>

        @php
            $points = [
                ['Tim berpengalaman', 'Dikerjakan engineer dengan rekam jejak proyek nyata.', 'M8 11a3 3 0 100-6 3 3 0 000 6zM2 20a6 6 0 0112 0M16 11a3 3 0 100-6M18 20a6 6 0 00-3-5.2'],
                ['Teknologi modern', 'Stack terbaru yang mudah dirawat dan dikembangkan.', 'M4 7h16v10H4zM8 11h4M8 14h8M4 17h16'],
                ['Kualitas terjaga', 'Proses QA dan code review di setiap rilis.', 'M12 3l7 3v6c0 4.4-3 7.7-7 9-4-1.3-7-4.6-7-9V6l7-3zM9 12l2 2 4-4'],
                ['Dukungan purna jual', 'Pendampingan setelah produk berjalan.', 'M4 12a8 8 0 1116 0M4 12h3m10 0h3M12 12l4-4M12 12v5'],
            ];
        @endphp
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($points as [$title, $text, $path])
                <div class="lift reveal reveal-d{{ $loop->iteration }} rounded-lg border border-blue-100 bg-white p-5">
                    <span class="icon-tile mb-3">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $path }}"/></svg>
                    </span>
                    <p class="font-semibold">{{ $title }}</p>
                    <p class="mt-1 text-sm text-slate-600">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
