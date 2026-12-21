<section id="home" class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-20 md:grid-cols-2">
    <div>
        <h1 class="reveal text-4xl font-bold leading-[1.15] tracking-tight md:text-5xl">
            {{ __('ui.hero.title') }}
        </h1>
        <p class="reveal reveal-d1 mt-5 max-w-lg text-slate-600">
            {{ __('ui.hero.subtitle') }}
        </p>
        <div class="reveal reveal-d2 mt-8 flex flex-wrap items-center gap-5">
            <a href="#products" class="btn btn-dark">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h10"/></svg>
                {{ __('ui.hero.explore') }}
            </a>
            <a href="#partners" class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-700 hover:underline">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 11a3 3 0 100-6 3 3 0 000 6zM2 20a6 6 0 0112 0M16 11a3 3 0 100-6M18 20a6 6 0 00-3-5.2"/></svg>
                {{ __('ui.hero.partners') }}
            </a>
        </div>
    </div>

    <div class="reveal reveal-d1">
        <div class="hero-frame tilt-3d dot-grid relative flex aspect-[4/3] items-center justify-center rounded-xl border border-blue-100 bg-blue-50/60 p-4 sm:p-6">
            <div class="animate-float flex h-full w-full items-center justify-center rounded-lg border border-blue-100 bg-white p-3 shadow-sm sm:p-5">
                <img src="{{ asset('images/logoCodebase.png') }}" alt="{{ __('ui.hero.logo_alt') }}" class="h-full w-full object-contain">
            </div>
            <span class="absolute bottom-3 left-3 h-2 w-2 rounded-full bg-brand" aria-hidden="true"></span>
        </div>
    </div>
</section>
