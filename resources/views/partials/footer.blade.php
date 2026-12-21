<footer class="bg-ink text-gray-300">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 md:grid-cols-4">
        <div>
            <div class="inline-flex items-center rounded-lg bg-white px-3 py-2">
                <img src="{{ asset('images/logoCodebase.png') }}" alt="{{ config('company.name') }}" class="h-8 w-auto object-contain">
            </div>
            <p class="mt-3 font-semibold text-white">{{ config('company.name') }}</p>
            <p class="mt-1 text-sm">{{ __('ui.footer.tagline') }}</p>
        </div>
        <div>
            <p class="font-semibold text-white">{{ __('ui.footer.navigation') }}</p>
            <ul class="mt-2 space-y-1 text-sm">
                @foreach (['home' => __('ui.nav.home'), 'about' => __('ui.nav.about'), 'products' => __('ui.nav.products'), 'partners' => __('ui.nav.partners'), 'contact' => __('ui.nav.contact')] as $id => $label)
                    <li><a href="{{ route('home') }}#{{ $id }}" class="hover:text-white">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <p class="font-semibold text-white">{{ __('ui.footer.contact') }}</p>
            <ul class="mt-2 space-y-1 text-sm">
                <li><a href="mailto:{{ config('company.email') }}" class="hover:text-white">{{ config('company.email') }}</a></li>
                <li><a href="https://wa.me/{{ config('company.whatsapp') }}" target="_blank" rel="noopener" class="hover:text-white">+{{ config('company.whatsapp') }}</a></li>
                <li class="leading-relaxed">{{ config('company.address') }}</li>
            </ul>
        </div>
        <div>
            <p class="font-semibold text-white">{{ __('ui.footer.social') }}</p>
            <ul class="mt-2 space-y-1 text-sm">
                <li>
                    <a href="{{ config('company.social.instagram') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 hover:text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17" cy="7" r="1" fill="currentColor" stroke="none"/></svg>
                        {{ __('ui.footer.instagram') }}
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="border-t border-gray-700 py-4 text-center text-xs">
        &copy; {{ date('Y') }} {{ config('company.name') }}. {{ __('ui.footer.rights') }}
    </div>
</footer>
