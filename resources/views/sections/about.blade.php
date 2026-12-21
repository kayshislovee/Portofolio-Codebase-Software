<section id="about" class="border-y border-blue-100 bg-blue-50/50 py-16">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 md:grid-cols-[1fr_1.4fr]">
        <div class="reveal">
            <div class="media-frame tilt-3d overflow-hidden rounded-xl border border-blue-100 bg-white">
                <img src="{{ asset('images/tentang.webp') }}" alt="Tim Codebase Digital Solutions" class="aspect-[4/3] w-full object-cover">
            </div>
        </div>
        <div>
            <h2 class="reveal text-3xl font-bold tracking-tight">{{ __('ui.about.title') }}</h2>
            <p class="reveal reveal-d1 mt-3 text-slate-600">
                {{ __('ui.about.body') }}
            </p>
            <div class="mt-6 grid gap-3 sm:grid-cols-3">
                @php
                    $cards = [
                        [__('ui.about.business_title'), __('ui.about.business_text'), 'M4 8h16v11H4zM9 8V5h6v3M4 13h16'],
                        [__('ui.about.focus_title'), __('ui.about.focus_text'), 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                        [__('ui.about.vision_title'), __('ui.about.vision_text'), 'M12 3l2.2 4.6 5 .7-3.6 3.5.9 5-4.5-2.4L7.5 17l.9-5L4.8 8.3l5-.7L12 3z'],
                    ];
                @endphp
                @foreach ($cards as [$title, $text, $path])
                    <div class="lift reveal reveal-d{{ $loop->iteration }} rounded-xl border border-blue-100 bg-white p-4">
                        <span class="icon-tile mb-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $path }}"/></svg>
                        </span>
                        <p class="font-semibold">{{ $title }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
