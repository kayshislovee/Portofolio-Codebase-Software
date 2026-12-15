<section id="partners" class="dot-grid border-y border-blue-100 bg-blue-50/60 py-16">
    <div class="mx-auto max-w-6xl px-4">
        <div class="reveal flex items-center gap-3">
            <span class="icon-tile">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 11a3 3 0 100-6 3 3 0 000 6zM2 20a6 6 0 0112 0M16 11a3 3 0 100-6M18 20a6 6 0 00-3-5.2"/></svg>
            </span>
            <div>
                <h2 class="text-3xl font-bold tracking-tight">Mitra Kami</h2>
                <p class="mt-1 text-slate-600">Logo, nama mitra, info kerja sama singkat.</p>
            </div>
        </div>

        @php
            $partnerList = $partners->values();
            $slots = 10; // slot mitra, boleh kosong
            $items = [];
            for ($i = 0; $i < $slots; $i++) {
                $partner = $partnerList->get($i);
                $items[] = [
                    'name' => $partner && $partner->name ? $partner->name : 'Mitra',
                    'logo' => $partner && $partner->logo ? $partner->logo : null,
                    'info' => $partner && $partner->info ? $partner->info : 'Belum diisi',
                ];
            }
        @endphp

        {{-- Salinan kedua disembunyikan dari pembaca layar agar tidak ganda --}}
        <div class="marquee mt-8 overflow-hidden py-2">
            <div class="marquee-track">
                @foreach ([1, 2] as $copy)
                    <div class="marquee-group" @if ($copy === 2) aria-hidden="true" @endif>
                        @foreach ($items as $item)
                            <div class="partner-card flex w-40 shrink-0 flex-col items-center justify-center rounded-lg border border-blue-100 bg-white px-4 py-5 text-center sm:w-44" title="{{ $item['info'] }}">
                                @if ($item['logo'])
                                    <img src="{{ asset($item['logo']) }}" alt="{{ $item['name'] }}" class="mx-auto h-10 object-contain">
                                @else
                                    <span class="icon-tile mx-auto">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                    </span>
                                @endif
                                <p class="mt-2 text-sm font-semibold text-slate-800">{{ $item['name'] }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-400">{{ $item['info'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
        <p class="mt-2 text-center text-xs text-slate-400">Arahkan kursor ke deretan mitra untuk menjeda</p>
    </div>
</section>
