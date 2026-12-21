@extends('layouts.app')

@section('title', $product->localized_name.' — '.config('company.name'))

@section('content')
    @php
        $gallery = $product->gallery ?: [];
        $shots = array_values($product->screenshots ?? []);
        // Gambar utama ditampilkan sebagai item pertama gallery; screenshot dokumentasi
        // tidak dimasukkan ke pemilih gambar utama.
        $thumbs = collect([$product->image])
            ->merge($gallery)
            ->filter()
            ->unique()
            ->take(4)
            ->values()
            ->all();
        $features = $product->localized_features;
    @endphp

    {{-- A. HEADER PRODUK --}}
    <section class="mx-auto grid max-w-6xl gap-10 px-4 py-10 lg:grid-cols-2">
        <div>
            <a href="{{ route('home') }}"
               class="mb-3 inline-flex items-center gap-1.5 rounded-lg border border-blue-100 bg-white px-3 py-1.5 text-xs font-semibold text-blue-700 transition-colors hover:border-blue-600 hover:bg-blue-600 hover:text-white">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 19l-7-7 7-7"/></svg>
                {{ __('ui.detail.back') }}
            </a>
            <div id="main-visual" class="relative overflow-hidden rounded-xl border border-blue-100 bg-blue-50">
                @include('partials.product-visual', ['product' => $product, 'class' => 'h-72 w-full md:h-96'])
                <span class="absolute right-3 top-3 rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ $product->genre }}</span>
            </div>

            <div class="mt-3 grid grid-cols-4 gap-3">
                @for ($i = 0; $i < 4; $i++)
                    @php $img = $thumbs[$i] ?? null; @endphp
                    <button type="button"
                            class="gallery-thumb reveal reveal-d{{ $i + 1 }} flex aspect-[4/3] items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-white {{ $img ? '' : 'border-dashed' }}"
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

            <h1 class="reveal reveal-d1 mt-4 text-3xl font-bold tracking-tight">{{ $product->localized_name }}</h1>
            <p class="reveal reveal-d2 mt-3 text-slate-600">{{ $product->localized_short_description }}</p>
            <p class="reveal reveal-d3 mt-6 text-2xl font-bold">{{ $product->formatted_price }}</p>

            <div class="mt-5 flex max-w-md flex-wrap gap-3">
                @switch($product->cta_type)
                    @case(\App\Models\Product::CTA_ORDER)
                        <a href="{{ $product->whatsappLink(__('ui.whatsapp.order', ['name' => $product->localized_name])) }}"
                           target="_blank" rel="noopener" class="btn btn-dark w-full">
                            {{ __('ui.detail.order') }}
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </a>
                        @break

                    @case(\App\Models\Product::CTA_VISIT)
                        @if ($product->website_url)
                            <a href="{{ $product->website_url }}" target="_blank" rel="noopener" class="btn btn-dark">
                                {{ __('ui.detail.visit') }}
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18"/><circle cx="6.5" cy="6.5" r=".7" fill="currentColor"/><circle cx="9" cy="6.5" r=".7" fill="currentColor"/></svg>
                            </a>
                        @endif
                        @if ($product->demo_url)
                            <a href="{{ $product->demo_url }}" target="_blank" rel="noopener" class="btn btn-outline">
                                {{ __('ui.detail.demo') }}
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5l11 7-11 7V5z"/></svg>
                            </a>
                        @endif
                        @break

                    @case(\App\Models\Product::CTA_DOWNLOAD)
                        @if ($product->app_store_url)
                            <a href="{{ $product->app_store_url }}" target="_blank" rel="noopener" class="btn btn-outline">
                                {{ __('ui.detail.app_store') }}
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v11m-5-5 5 5 5-5M5 19h14"/></svg>
                            </a>
                        @endif
                        @if ($product->play_store_url)
                            <a href="{{ $product->play_store_url }}" target="_blank" rel="noopener" class="btn btn-outline">
                                {{ __('ui.detail.google_play') }}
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
                <div class="reveal mt-6 rounded-xl border border-blue-100 bg-blue-50/50 p-4">
                    <p class="flex items-center gap-2 text-sm font-bold text-ink">
                        <span class="icon-tile h-7 w-7">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.2 4.6 5 .7-3.6 3.5.9 5-4.5-2.4L7.5 17l.9-5L4.8 8.3l5-.7L12 3z"/></svg>
                        </span>
                        {{ __('ui.detail.features') }}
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
                <h2 class="text-2xl font-bold tracking-tight">{{ __('ui.detail.description') }}</h2>
            </div>
            <p class="reveal reveal-d1 mt-1 text-slate-500">{{ __('ui.detail.description_sub') }}</p>
            <div class="reveal reveal-d2 mt-6 space-y-4 rounded-xl border border-slate-200 bg-white p-6 text-slate-700">
                @foreach ($product->description_paragraphs as $para)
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
                    <h2 class="text-2xl font-bold tracking-tight">{{ __('ui.detail.docs') }}</h2>
                    <p class="mt-1 text-slate-500">{{ __('ui.detail.docs_sub') }}</p>
                </div>
            </div>

            <p class="mt-6 text-xs text-slate-400">{{ __('ui.detail.docs_hint') }}</p>

            @php
                $frames = [['label' => __('ui.detail.video_demo'), 'image' => null, 'video' => $product->video_url]];
                foreach (array_slice($shots, 0, 6) as $i => $shot) {
                    $frames[] = [
                        'label' => $i < 2
                            ? __('ui.detail.screenshot', ['n' => $i + 1])
                            : __('ui.detail.photo', ['n' => $i + 1]),
                        'image' => $shot,
                    ];
                }
                // Minimal enam frame supaya geser ke samping terasa
                while (count($frames) < 6) {
                    $frames[] = ['label' => __('ui.detail.photo', ['n' => count($frames)]), 'image' => null];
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

                <button type="button" id="doc-prev" aria-label="{{ __('ui.detail.prev') }}"
                        class="absolute left-2 top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white text-slate-500 shadow-lg ring-1 ring-slate-200 transition hover:scale-105 hover:text-slate-800 disabled:pointer-events-none disabled:opacity-0">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" id="doc-next" aria-label="{{ __('ui.detail.next') }}"
                        class="absolute right-2 top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white text-slate-500 shadow-lg ring-1 ring-slate-200 transition hover:scale-105 hover:text-slate-800 disabled:pointer-events-none disabled:opacity-0">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>
    </section>

    {{-- E. CTA PRODUK SERUPA --}}
    <section class="py-16 text-center">
        <div class="mx-auto max-w-2xl px-4">
            <h2 class="reveal text-3xl font-bold tracking-tight md:text-4xl">{{ __('ui.detail.similar_title') }}</h2>
            <p class="reveal reveal-d1 mt-3 text-slate-600">{{ __('ui.detail.similar_text') }}</p>
            <a href="{{ $product->whatsappLink(__('ui.whatsapp.similar', ['name' => $product->localized_name])) }}"
               target="_blank" rel="noopener" class="btn btn-dark reveal reveal-d2 mt-6">
                {{ __('ui.detail.chat') }}
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </a>
        </div>
    </section>
@endsection
