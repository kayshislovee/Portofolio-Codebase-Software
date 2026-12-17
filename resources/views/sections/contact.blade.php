<section id="contact" class="border-t border-blue-100 bg-blue-50/50 py-16">
    <div class="mx-auto max-w-6xl px-4">
        <div class="reveal flex items-center gap-3">
            <span class="icon-tile">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4zM4 6l8 7 8-7"/></svg>
            </span>
            <div>
                <h2 class="text-3xl font-bold tracking-tight">Mari bekerja sama</h2>
                <p class="mt-1 text-slate-600">Ajakan menggunakan produk atau menjadi mitra.</p>
                <p class="mt-1 flex items-center gap-1.5 text-sm text-slate-500">
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-5.1-7-11a7 7 0 1114 0c0 5.9-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    {{ config('company.address') }}
                </p>
            </div>
        </div>

        <div class="mt-8 grid gap-4 md:grid-cols-3">
            <a href="mailto:{{ config('company.email') }}" class="lift reveal min-w-0 rounded-lg border border-blue-100 bg-white p-6 text-center hover:border-blue-400">
                <span class="icon-tile mx-auto">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4zM4 6l8 7 8-7"/></svg>
                </span>
                <p class="mt-3 text-sm text-slate-500">Email</p>
                <p class="mt-1 break-all font-semibold">{{ config('company.email') }}</p>
            </a>
            <a href="https://wa.me/{{ config('company.whatsapp') }}" target="_blank" rel="noopener" class="lift reveal reveal-d1 min-w-0 rounded-lg border border-blue-100 bg-white p-6 text-center hover:border-blue-400">
                <span class="icon-tile mx-auto">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4l3 2 2-1 2 4-2 2a12 12 0 006 6l2-2 4 2-1 3a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg>
                </span>
                <p class="mt-3 text-sm text-slate-500">WhatsApp</p>
                <p class="mt-1 font-semibold">+{{ config('company.whatsapp') }}</p>
            </a>
            <div class="lift reveal reveal-d2 min-w-0 rounded-lg border border-blue-100 bg-white p-6 text-center">
                <span class="icon-tile mx-auto">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17" cy="7" r="1" fill="currentColor" stroke="none"/></svg>
                </span>
                <p class="mt-3 text-sm text-slate-500">Media sosial</p>
                <p class="mt-1 font-semibold">
                    <a href="{{ config('company.social.instagram') }}" target="_blank" rel="noopener" class="hover:underline">Instagram</a>
                </p>
            </div>
        </div>

        <a href="https://wa.me/{{ config('company.whatsapp') }}" target="_blank" rel="noopener" class="btn btn-dark reveal mt-8">
            Hubungi Kami
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>
    </div>
</section>
