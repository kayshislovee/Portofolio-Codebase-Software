@php
    $links = ['home' => 'Home', 'about' => 'About', 'products' => 'Products', 'partners' => 'Partners', 'contact' => 'Contact'];
@endphp
<header class="sticky top-0 z-50 border-b border-gray-200 bg-white/90 backdrop-blur">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
        <a href="{{ route('home') }}#home" class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-md border border-gray-300 bg-gray-100 text-xs font-bold">Logo</span>
            <span class="font-semibold">{{ config('company.name') }}</span>
        </a>

        <ul class="hidden items-center gap-6 text-sm font-semibold md:flex">
            @foreach ($links as $id => $label)
                <li><a href="{{ route('home') }}#{{ $id }}" class="hover:text-brand">{{ $label }}</a></li>
            @endforeach
        </ul>

        <button type="button" id="nav-toggle" class="rounded-md border border-gray-300 p-2 md:hidden" aria-label="Menu">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </nav>
    <ul id="nav-menu" class="hidden border-t border-gray-200 px-4 py-2 text-sm font-semibold md:hidden">
        @foreach ($links as $id => $label)
            <li><a href="{{ route('home') }}#{{ $id }}" class="block py-2">{{ $label }}</a></li>
        @endforeach
    </ul>
</header>
