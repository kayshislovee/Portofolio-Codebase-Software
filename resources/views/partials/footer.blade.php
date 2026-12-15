<footer class="bg-ink text-gray-300">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 md:grid-cols-4">
        <div>
            <p class="font-semibold text-white">Logo + {{ config('company.name') }}</p>
            <p class="mt-2 text-sm">{{ config('company.tagline') }}</p>
        </div>
        <div>
            <p class="font-semibold text-white">Navigasi</p>
            <ul class="mt-2 space-y-1 text-sm">
                @foreach (['home' => 'Home', 'about' => 'About', 'products' => 'Products', 'partners' => 'Partners', 'contact' => 'Contact'] as $id => $label)
                    <li><a href="{{ route('home') }}#{{ $id }}" class="hover:text-white">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <p class="font-semibold text-white">Kontak</p>
            <ul class="mt-2 space-y-1 text-sm">
                <li><a href="mailto:{{ config('company.email') }}" class="hover:text-white">{{ config('company.email') }}</a></li>
                <li><a href="https://wa.me/{{ config('company.whatsapp') }}" class="hover:text-white">WhatsApp</a></li>
                <li>{{ config('company.address') }}</li>
            </ul>
        </div>
        <div>
            <p class="font-semibold text-white">Social media</p>
            <ul class="mt-2 space-y-1 text-sm">
                <li><a href="{{ config('company.social.instagram') }}" class="hover:text-white">Instagram</a></li>
                <li><a href="{{ config('company.social.linkedin') }}" class="hover:text-white">LinkedIn</a></li>
                <li><a href="{{ config('company.social.youtube') }}" class="hover:text-white">YouTube</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-gray-700 py-4 text-center text-xs">
        &copy; {{ date('Y') }} {{ config('company.name') }}. All rights reserved.
    </div>
</footer>
