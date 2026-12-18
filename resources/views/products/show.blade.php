@extends('layouts.app')

@section('title', $product->name.' — '.config('company.name'))

@section('content')
    @php
        $gallery = $product->gallery ?: [];
        $shots = array_values($product->screenshots ?? []);
        // Gambar utama ikut jadi thumbnail pertama agar bisa kembali setelah berganti gambar
        $thumbs = collect([$product->image])
            ->merge($gallery)
            ->merge($shots)
            ->filter()
            ->unique()
            ->take(4)
            ->values()
            ->all();
        $features = $product->features ?: [];
    @endphp

    {{-- A. HEADER PRODUK --}}
    <section class="mx-auto grid max-w-6xl gap-10 px-4 py-10 lg:grid-cols-2">
        <div>
            <a href="{{ route('home') }}"
               class="mb-3 inline-flex items-center gap-1.5 rounded-md border border-blue-100 bg-white px-3 py-1.5 text-xs font-semibold text-blue-700 transition-colors hover:border-blue-600 hover:bg-blue-600 hover:text-white">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Home
            </a>
            <div id="main-visual" class="relative overflow-hidden rounded-lg border border-blue-100 bg-blue-50">
                @include('partials.product-visual', ['product' => $product, 'class' => 'h-72 w-full md:h-96'])
                <span class="absolute right-3 top-3 rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ $product->genre }}</span>
            </div>

            <div class="mt-3 grid grid-cols-4 gap-3">
                @for ($i = 0; $i < 4; $i++)
                    @php $img = $thumbs[$i] ?? null; @endphp
                    <button type="button"
                            class="gallery-thumb reveal reveal-d{{ $i + 1 }} flex aspect-[4/3] items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-white {{ $img ? '' : 'border-dashed' }}"
                            @if ($img) data-image="{{ asset($img) }}" aria-label="Lihat gambar {{ $i + 1 }}" @else disabled aria-label="Slot gambar {{ $i + 1 }} kosong" @endif>
                        @if ($img)
                            <img src="{{ asset($img) }}" alt="" class="h-full w-full object-cover">
                        @else
                            <svg class="h-5 w-5 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 6.5A1.5 1.5 0 015.5 5h2l1.2-1.5h6.6L16.5 5h2A1.5 1.5 0 0120 6.5v11a1.5 1.5 0 01-1.5 1.5h-13A1.5 1.5 0 014 17.5v-11z"/>
                                <circle cx="12" cy="12" r="3.5"/>
                            </svg>
                        @endif
                    </button>
                @endfor
            </div>
        </div>

        <div>
            <div class="reveal flex flex-wrap gap-2">
                @foreach ($product->platform_labels as $label)
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-200 bg-white px-3 py-1 text-xs font-semibold text-blue-700">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 18V6m-6 6h12"/></svg>
                        {{ $label }}
                    </span>
                @endforeach
            </div>

            <h1 class="reveal reveal-d1 mt-4 text-3xl font-bold tracking-tight">{{ $product->name }}</h1>
            <p class="reveal reveal-d2 mt-3 text-slate-600">{{ $product->short_description }}</p>
            <p class="reveal reveal-d3 mt-6 text-2xl font-bold">{{ $product->formatted_price }}</p>

            <div class="mt-5 flex max-w-md flex-wrap gap-3">
                @switch($product->cta_type)
                    @case(\App\Models\Product::CTA_ORDER)
                        <a href="{{ $product->whatsappLink('Halo, saya ingin memesan produk "'.$product->name.'".') }}"
                           target="_blank" rel="noopener" class="btn btn-dark w-full">
                            Pesan Produk
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </a>
                        @break

                    @case(\App\Models\Product::CTA_VISIT)
                        @if ($product->website_url)
                            <a href="{{ $product->website_url }}" target="_blank" rel="noopener" class="btn btn-dark">
                                Kunjungi Website
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 5h5v5M19 5l-8 8M19 14v4a1 1 0 01-1 1H6a1 1 0 01-1-1V6a1 1 0 011-1h4"/></svg>
                            </a>
                        @endif
                        @if ($product->demo_url)
                            <a href="{{ $product->demo_url }}" target="_blank" rel="noopener" class="btn btn-outline">
                                Lihat Demo
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5l11 7-11 7V5z"/></svg>
                            </a>
                        @endif
                        @break

                    @case(\App\Models\Product::CTA_DOWNLOAD)
                        @if ($product->app_store_url)
                            <a href="{{ $product->app_store_url }}" target="_blank" rel="noopener" class="btn btn-outline">
                                App Store
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v11m-5-5 5 5 5-5M5 19h14"/></svg>
                            </a>
                        @endif
                        @if ($product->play_store_url)
                            <a href="{{ $product->play_store_url }}" target="_blank" rel="noopener" class="btn btn-outline">
                                Google Play
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v11m-5-5 5 5 5-5M5 19h14"/></svg>
                            </a>
                        @endif
                        @break
                @endswitch
            </div>

            @if ($product->app_store_url || $product->play_store_url)
                <div class="mt-4 max-w-md">
                    @include('partials.store-badges', ['product' => $product])
                </div>
            @endif

            @if (count($features))
                <div class="reveal mt-6 rounded-lg border border-blue-100 bg-blue-50/50 p-4">
                    <p class="flex items-center gap-2 text-sm font-bold text-ink">
                        <span class="icon-tile h-7 w-7">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.2 4.6 5 .7-3.6 3.5.9 5-4.5-2.4L7.5 17l.9-5L4.8 8.3l5-.7L12 3z"/></svg>
                        </span>
                        Fitur Utama
                    </p>
                    <ul class="mt-3 grid gap-2 sm:grid-cols-2">
                        @foreach ($features as $feature)
                            <li class="flex items-start gap-2 text-sm text-slate-700">
                                <span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-600">
                                    <svg class="h-2.5 w-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>
                                </span>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </section>

    {{-- B. DESKRIPSI LENGKAP --}}
    <section class="border-y border-slate-200 bg-slate-50 py-12">
        <div class="mx-auto max-w-6xl px-4">
            <div class="reveal flex items-center gap-3">
                <span class="icon-tile">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3h7l5 5v13a1 1 0 01-1 1H7a1 1 0 01-1-1V4a1 1 0 011-1z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
                </span>
                <h2 class="text-2xl font-bold tracking-tight">Deskripsi Produk</h2>
            </div>
            <p class="reveal reveal-d1 mt-1 text-slate-500">Penjelasan lengkap produk.</p>
            <div class="reveal reveal-d2 mt-6 space-y-4 rounded-lg border border-slate-200 bg-white p-6 text-slate-700">
                @foreach (preg_split("/\n{2,}/", (string) $product->description) as $para)
                    <p>{{ $para }}</p>
                @endforeach
            </div>
        </div>
    </section>

    {{-- C. DOKUMENTASI --}}
    <section class="border-y border-slate-200 bg-white py-12">
        <div class="mx-auto max-w-6xl px-4">
            <div class="reveal flex items-center gap-3">
                <span class="icon-tile">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6.5A1.5 1.5 0 015.5 5h2l1.2-1.5h6.6L16.5 5h2A1.5 1.5 0 0120 6.5v11a1.5 1.5 0 01-1.5 1.5h-13A1.5 1.5 0 014 17.5v-11z"/><circle cx="12" cy="12" r="3.5"/></svg>
                </span>
                <div>
                    <h2 class="text-2xl font-bold tracking-tight">Dokumentasi</h2>
                    <p class="mt-1 text-slate-500">Screenshot, video demo, dan panduan.</p>
                </div>
            </div>

            <p class="mt-6 text-xs text-slate-400">Geser atau pakai tombol untuk melihat semua frame</p>

            @php
                $frames = [['label' => 'Video demo', 'image' => null, 'video' => $product->video_url]];
                foreach (array_slice($shots, 0, 6) as $i => $shot) {
                    $frames[] = [
                        'label' => ($i < 2 ? 'Screenshot ' : 'Foto ').($i + 1),
                        'image' => $shot,
                    ];
                }
                // Minimal enam frame supaya geser ke samping terasa
                while (count($frames) < 6) {
                    $frames[] = ['label' => 'Foto '.count($frames), 'image' => null];
                }
            @endphp

            <div class="relative mt-4">
                <div id="doc-track" class="doc-track gap-4 pb-2">
                @foreach ($frames as $index => $frame)
                    <figure class="doc-slide doc-frame reveal snap-start" style="--reveal-delay: {{ ($index % 4) * 60 }}ms">
                        @if (!empty($frame['video']))
                            <div class="h-full w-full">
                                <iframe src="{{ $frame['video'] }}" class="h-full w-full" allowfullscreen loading="lazy"></iframe>
                            </div>
                        @elseif ($frame['image'])
                            <img src="{{ asset($frame['image']) }}" alt="{{ $frame['label'] }}">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-slate-50 text-slate-300">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M4 6.5A1.5 1.5 0 015.5 5h2l1.2-1.5h6.6L16.5 5h2A1.5 1.5 0 0120 6.5v11a1.5 1.5 0 01-1.5 1.5h-13A1.5 1.5 0 014 17.5v-11z"/>
                                    <circle cx="12" cy="12" r="3.5"/>
                                </svg>
                            </div>
                        @endif
                    </figure>
                @endforeach
                </div>

                <button type="button" id="doc-prev" aria-label="Frame sebelumnya"
                        class="absolute left-2 top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white text-slate-500 shadow-lg ring-1 ring-slate-200 transition hover:scale-105 hover:text-slate-800 disabled:pointer-events-none disabled:opacity-0">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" id="doc-next" aria-label="Frame berikutnya"
                        class="absolute right-2 top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white text-slate-500 shadow-lg ring-1 ring-slate-200 transition hover:scale-105 hover:text-slate-800 disabled:pointer-events-none disabled:opacity-0">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>
    </section>

    {{-- E. CTA PRODUK SERUPA --}}
    <section class="py-16 text-center">
        <div class="mx-auto max-w-2xl px-4">
            <h2 class="reveal text-3xl font-bold tracking-tight md:text-4xl">Tertarik dengan produk yang mirip?</h2>
            <p class="reveal reveal-d1 mt-3 text-slate-600">Ceritakan kebutuhanmu, tim kami siap membantu membuatkan solusi serupa.</p>
            <a href="{{ $product->whatsappLink('Halo, saya tertarik dengan produk serupa "'.$product->name.'".') }}"
               target="_blank" rel="noopener" class="btn btn-dark reveal reveal-d2 mt-6">
                Chat via WhatsApp
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </a>
        </div>
    </section>
@endsection
