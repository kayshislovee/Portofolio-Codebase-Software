@php
    $links = [
        'home' => __('ui.nav.home'),
        'about' => __('ui.nav.about'),
        'products' => __('ui.nav.products'),
        'partners' => __('ui.nav.partners'),
        'contact' => __('ui.nav.contact'),
    ];
    $locales = ['id' => 'ID', 'en' => 'EN'];
@endphp
<header class="sticky top-0 z-50 border-b border-gray-200 bg-white/90 backdrop-blur">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
        <a href="{{ route('home') }}#home" class="flex items-center gap-3">
            <img src="{{ asset('images/logoCodebase.png') }}" alt="Codebase" class="h-10 w-auto object-contain">
        </a>

        <ul class="hidden items-center gap-6 text-sm font-semibold md:flex">
            @foreach ($links as $id => $label)
                <li><a href="{{ route('home') }}#{{ $id }}" class="hover:text-brand">{{ $label }}</a></li>
            @endforeach
        </ul>

        <div class="flex items-center gap-2">
            <div class="hidden items-center gap-1 md:flex" aria-label="{{ __('ui.nav.language') }}">
                @foreach ($locales as $code => $label)
                    <a href="{{ route('locale.switch', $code) }}"
                       class="rounded-lg px-2 py-1 text-xs font-semibold transition-colors {{ app()->getLocale() === $code ? 'bg-brand text-white' : 'text-slate-500 hover:text-brand' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <button type="button" id="nav-toggle" class="rounded-lg border border-gray-300 p-2 md:hidden"
                    aria-label="{{ __('ui.nav.open') }}" aria-controls="mobile-sidebar" aria-expanded="false">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </nav>
</header>

{{-- Sidebar mobile --}}
<div id="mobile-sidebar" class="mobile-sidebar fixed inset-0 z-[60] md:hidden" aria-hidden="true" inert>
    <div id="sidebar-overlay" class="mobile-sidebar-overlay absolute inset-0 bg-slate-900/40"></div>
    <aside class="mobile-sidebar-panel absolute right-0 top-0 flex h-full w-[82%] max-w-xs flex-col bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-blue-50 px-5 py-4">
            <img src="{{ asset('images/logoCodebase.png') }}" alt="Codebase" class="h-8 w-auto object-contain">
            <button type="button" id="sidebar-close" class="rounded-lg border border-blue-100 p-2 text-slate-500 transition-colors hover:bg-blue-50 hover:text-blue-700" aria-label="{{ __('ui.nav.close') }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 py-5">
            <ul class="space-y-2.5">
                @foreach ($links as $id => $label)
                    <li class="mobile-sidebar-item" style="--i: {{ $loop->index }}">
                        <a href="{{ route('home') }}#{{ $id }}"
                           class="flex items-center justify-between rounded-lg border border-blue-100 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition-colors hover:border-blue-400 hover:bg-blue-50 hover:text-blue-700">
                            {{ $label }}
                            <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="border-t border-blue-50 px-5 py-4">
            <div class="flex gap-2" aria-label="{{ __('ui.nav.language') }}">
                @foreach ($locales as $code => $label)
                    <a href="{{ route('locale.switch', $code) }}"
                       class="rounded-lg border px-3 py-1.5 text-xs font-semibold transition-colors {{ app()->getLocale() === $code ? 'border-brand bg-brand text-white' : 'border-blue-100 text-slate-500 hover:border-blue-400 hover:text-brand' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <p class="mt-3 text-xs text-slate-400">{{ config('company.name') }}</p>
        </div>
    </aside>
</div>
