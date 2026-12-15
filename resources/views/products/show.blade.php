@extends('layouts.app')

@section('title', $product->name.' — '.config('company.name'))

@section('content')
    {{-- A. HEADER PRODUK --}}
    <section class="mx-auto grid max-w-6xl gap-10 px-4 py-10 lg:grid-cols-2">
        <div>
            @php
                $gallery = $product->gallery ?: [];
            @endphp
            <div id="main-visual" class="overflow-hidden rounded-xl border border-gray-300">
                @include('partials.product-visual', ['product' => $product, 'class' => 'h-72 w-full md:h-96'])
            </div>
            @if (count($gallery))
                <div class="mt-3 grid grid-cols-4 gap-3">
                    @foreach (array_slice($gallery, 0, 4) as $img)
                        <img src="{{ asset($img) }}" alt="" class="gallery-thumb h-20 w-full cursor-pointer rounded-md border border-gray-300 object-cover">
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <a href="{{ route('home') }}#products" class="text-sm text-gray-500 hover:text-brand">← Kembali ke Products</a>

            <div class="mt-3 flex flex-wrap gap-2">
                @foreach ($product->platform_labels as $label)
                    <span class="rounded-full border border-gray-400 px-3 py-1 text-xs font-semibold">{{ $label }}</span>
                @endforeach
                <span class="rounded-full bg-ink px-3 py-1 text-xs font-semibold text-white">{{ $product->genre }}</span>
            </div>

            <h1 class="mt-3 text-3xl font-bold">{{ $product->name }}</h1>
            <p class="mt-3 text-gray-600">{{ $product->short_description }}</p>
            <p class="mt-6 text-2xl font-bold">{{ $product->formatted_price }}</p>

            {{-- Tombol di bawah harga: 3 kasus --}}
            <div class="mt-4 flex flex-wrap gap-3">
                @switch($product->cta_type)
                    @case(\App\Models\Product::CTA_ORDER)
                        {{-- Kasus 1: produk belum terjual --}}
                        <a href="{{ $product->whatsappLink('Halo, saya ingin memesan produk "'.$product->name.'".') }}"
                           target="_blank" rel="noopener" class="btn btn-dark">🛒 Pesan Produk</a>
                        @break

                    @case(\App\Models\Product::CTA_VISIT)
                        {{-- Kasus 2: produk web --}}
                        @if ($product->website_url)
                            <a href="{{ $product->website_url }}" target="_blank" rel="noopener" class="btn btn-dark">🌐 Kunjungi Website</a>
                        @endif
                        @if ($product->demo_url)
                            <a href="{{ $product->demo_url }}" target="_blank" rel="noopener" class="btn btn-outline">▷ Lihat Demo</a>
                        @endif
                        @break

                    @case(\App\Models\Product::CTA_DOWNLOAD)
                        {{-- Kasus 3: produk aplikasi --}}
                        @if ($product->app_store_url)
                            <a href="{{ $product->app_store_url }}" target="_blank" rel="noopener" class="btn btn-outline">⬇ App Store</a>
                        @endif
                        @if ($product->play_store_url)
                            <a href="{{ $product->play_store_url }}" target="_blank" rel="noopener" class="btn btn-outline">▷ Google Play</a>
                        @endif
                        @break
                @endswitch
            </div>
        </div>
    </section>

    {{-- B. DESKRIPSI LENGKAP --}}
    <section class="border-y border-dashed border-gray-300 bg-gray-50 py-12">
        <div class="mx-auto max-w-6xl px-4">
            <h2 class="text-2xl font-bold">Deskripsi Produk</h2>
            <p class="mt-1 text-gray-600">Penjelasan lengkap produk.</p>
            <div class="mt-6 space-y-4 rounded-lg border border-gray-300 bg-white p-6 text-gray-700">
                @foreach (preg_split("/\n{2,}/", (string) $product->description) as $para)
                    <p>{{ $para }}</p>
                @endforeach
            </div>
        </div>
    </section>

    {{-- C. FITUR --}}
    <section class="py-12">
        <div class="mx-auto max-w-6xl px-4">
            <h2 class="text-2xl font-bold">Fitur Utama</h2>
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($product->features ?? [] as $feature)
                    <div class="flex items-center gap-2 rounded-lg border border-gray-300 bg-gray-50 p-4 text-sm font-semibold">
                        <span class="text-brand">✓</span> {{ $feature }}
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- D. DOKUMENTASI --}}
    <section class="border-y border-dashed border-gray-300 bg-gray-50 py-12">
        <div class="mx-auto max-w-6xl px-4">
            <h2 class="text-2xl font-bold">Dokumentasi</h2>
            <p class="mt-1 text-gray-600">Screenshot, video demo, panduan.</p>
            <div class="mt-6 grid gap-4 md:grid-cols-[2fr_1fr_1fr]">
                @if ($product->video_url)
                    <div class="aspect-video overflow-hidden rounded-lg border border-gray-300">
                        <iframe src="{{ $product->video_url }}" class="h-full w-full" allowfullscreen loading="lazy"></iframe>
                    </div>
                @else
                    <div class="flex aspect-video items-center justify-center rounded-lg border border-gray-300 bg-gray-200 text-sm text-gray-500">Video demo</div>
                @endif

                @forelse (array_slice($product->screenshots ?? [], 0, 2) as $shot)
                    <img src="{{ asset($shot) }}" alt="Screenshot" class="h-full w-full rounded-lg border border-gray-300 object-cover">
                @empty
                    <div class="flex min-h-40 items-center justify-center rounded-lg border border-gray-300 bg-gray-200 text-sm text-gray-500">Screenshot</div>
                    <div class="flex min-h-40 items-center justify-center rounded-lg border border-gray-300 bg-gray-200 text-sm text-gray-500">Screenshot</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- E. CTA PRODUK SERUPA --}}
    <section class="py-16 text-center">
        <div class="mx-auto max-w-2xl px-4">
            <h2 class="text-3xl font-extrabold md:text-4xl">Tertarik dengan produk yang mirip?</h2>
            <p class="mt-3 text-gray-600">Ceritakan kebutuhanmu, tim kami siap membantu membuatkan solusi serupa.</p>
            <a href="{{ $product->whatsappLink('Halo, saya tertarik dengan produk serupa "'.$product->name.'".') }}"
               target="_blank" rel="noopener" class="btn btn-dark mt-6">Chat via WhatsApp</a>
        </div>
    </section>
@endsection
