<section id="contact" class="border-t border-dashed border-gray-300 bg-gray-50 py-16">
    <div class="mx-auto max-w-6xl px-4">
        <h2 class="text-3xl font-bold">Mari bekerja sama</h2>
        <p class="mt-2 text-gray-600">Ajakan menggunakan produk atau menjadi mitra.</p>

        <div class="mt-8 grid gap-4 md:grid-cols-3">
            <a href="mailto:{{ config('company.email') }}" class="rounded-lg border border-gray-300 bg-white p-6 text-center hover:border-brand">
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-semibold">{{ config('company.email') }}</p>
            </a>
            <a href="https://wa.me/{{ config('company.whatsapp') }}" target="_blank" rel="noopener" class="rounded-lg border border-gray-300 bg-white p-6 text-center hover:border-brand">
                <p class="text-sm text-gray-500">WhatsApp</p>
                <p class="font-semibold">+{{ config('company.whatsapp') }}</p>
            </a>
            <div class="rounded-lg border border-gray-300 bg-white p-6 text-center">
                <p class="text-sm text-gray-500">Media sosial</p>
                <p class="font-semibold">
                    <a href="{{ config('company.social.instagram') }}" class="hover:text-brand">IG</a> ·
                    <a href="{{ config('company.social.linkedin') }}" class="hover:text-brand">LinkedIn</a> ·
                    <a href="{{ config('company.social.youtube') }}" class="hover:text-brand">YouTube</a>
                </p>
            </div>
        </div>

        <a href="https://wa.me/{{ config('company.whatsapp') }}" target="_blank" rel="noopener" class="btn btn-dark mt-8">Hubungi Kami</a>
    </div>
</section>
