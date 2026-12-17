{{-- Tombol unduh App Store / Google Play. Satu link = badge memanjang. --}}
@php $compact = $compact ?? false; @endphp
<div class="{{ $compact ? 'flex flex-col gap-1.5 sm:flex-row sm:gap-2' : 'flex gap-2' }}">
    @if ($product->app_store_url)
        <a href="{{ $product->app_store_url }}" target="_blank" rel="noopener"
           aria-label="Download di App Store"
           class="flex min-w-0 flex-1 items-center gap-2 rounded-md bg-ink text-white transition-colors hover:bg-slate-700 {{ $compact ? 'gap-1.5 px-2 py-1.5 sm:gap-2 sm:px-2.5 sm:py-2' : 'px-2.5 py-2' }}">
            <svg class="{{ $compact ? 'h-4 w-4 sm:h-6 sm:w-6' : 'h-6 w-6' }} shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M16.4 12.5c0 2.5 2.2 3.3 2.22 3.34-.02.06-.35 1.2-1.15 2.38-.69 1.02-1.41 2.04-2.54 2.06-1.11.02-1.47-.66-2.74-.66-1.27 0-1.67.64-2.72.68-1.09.04-1.92-1.1-2.61-2.12C5.34 14.13 4.26 10.4 5.79 7.87c.72-1.25 2.01-2.04 3.4-2.06 1.06-.02 2.06.73 2.71.73.65 0 1.87-.9 3.15-.77.54.02 2.05.22 3.02 1.64-.08.05-1.8 1.05-1.8 3.12zM14.7 4.9c.6-.73 1-1.75.89-2.76-.86.04-1.9.58-2.52 1.3-.55.64-1.03 1.66-.9 2.64.96.08 1.94-.49 2.53-1.18z"/>
            </svg>
            <span class="min-w-0 text-left leading-tight">
                <span class="{{ $compact ? 'hidden sm:block' : 'block' }} text-[9px] font-normal text-slate-200">Download on the</span>
                <span class="block truncate font-semibold {{ $compact ? 'text-[11px] sm:text-sm' : 'text-sm' }}">App Store</span>
            </span>
        </a>
    @endif

    @if ($product->play_store_url)
        <a href="{{ $product->play_store_url }}"
           target="_blank" rel="noopener"
           aria-label="Dapatkan di Google Play"
           class="flex min-w-0 flex-1 items-center gap-2 rounded-md bg-ink text-white transition-colors hover:bg-slate-700 {{ $compact ? 'gap-1.5 px-2 py-1.5 sm:gap-2 sm:px-2.5 sm:py-2' : 'px-2.5 py-2' }}">
            <img src="{{ asset('images/playstore.png') }}" alt="" class="{{ $compact ? 'h-4 w-4 sm:h-6 sm:w-6' : 'h-6 w-6' }} shrink-0 object-contain">
            <span class="min-w-0 text-left leading-tight">
                <span class="{{ $compact ? 'hidden sm:block' : 'block' }} text-[9px] font-normal text-slate-200">GET IT ON</span>
                <span class="block truncate font-semibold {{ $compact ? 'text-[11px] sm:text-sm' : 'text-sm' }}">Google Play</span>
            </span>
        </a>
    @endif
</div>
