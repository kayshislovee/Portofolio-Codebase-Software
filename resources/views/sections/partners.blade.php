<section id="partners" class="border-y border-dashed border-gray-300 bg-gray-50 py-16">
    <div class="mx-auto max-w-6xl px-4">
        <h2 class="text-3xl font-bold">Mitra Kami</h2>
        <p class="mt-2 text-gray-600">Logo, nama mitra, info kerja sama singkat.</p>
        <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-5">
            @forelse ($partners as $partner)
                <div class="rounded-lg border border-gray-300 bg-white p-5 text-center" title="{{ $partner->info }}">
                    @if ($partner->logo)
                        <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}" class="mx-auto h-10 object-contain">
                    @else
                        <div class="mx-auto flex h-10 w-10 items-center justify-center rounded bg-gray-200 text-xs font-bold text-gray-500">Logo</div>
                    @endif
                    <p class="mt-2 text-sm font-semibold">{{ $partner->name }}</p>
                </div>
            @empty
                <p class="col-span-full text-gray-500">Belum ada mitra.</p>
            @endforelse
        </div>
    </div>
</section>
