<section id="products" class="mx-auto max-w-6xl px-4 py-16">
    <div class="reveal flex items-center gap-3">
        <span class="icon-tile">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16v13H4zM9 7V4h6v3M4 12h16M11 12v3h2v-3"/></svg>
        </span>
        <h2 class="text-3xl font-bold tracking-tight">{{ __('ui.products.title') }}</h2>
    </div>
    <p class="reveal reveal-d1 mt-3 text-slate-600">{{ __('ui.products.subtitle') }}</p>

    <div class="mt-6 flex flex-wrap items-center gap-3">
        <span class="text-sm font-semibold">{{ __('ui.products.platform') }}</span>
        <div id="platform-filter" class="flex flex-wrap gap-2">
            <button type="button" data-platform="all" class="platform-pill btn btn-dark !py-1.5">{{ __('ui.products.all') }}</button>
            @foreach (config('company.platforms') as $key => $label)
                <button type="button" data-platform="{{ $key }}" class="platform-pill btn btn-outline !py-1.5">{{ $label }}</button>
            @endforeach
        </div>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <label for="category-filter" class="text-sm font-semibold">{{ __('ui.products.category') }}</label>
        <select id="category-filter" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="all">{{ __('ui.products.all_categories') }}</option>
            @foreach (config('company.categories') as $key => $label)
                <option value="{{ $key }}">{{ __('ui.categories.'.$key) }}</option>
            @endforeach
        </select>
        <span class="text-xs text-slate-400">{{ __('ui.products.hint') }}</span>
    </div>

    <div id="product-grid" class="mt-8 grid grid-cols-2 gap-3 sm:gap-6 lg:grid-cols-3">
        @foreach ($products as $product)
            @include('partials.product-card', ['product' => $product, 'delay' => ($loop->index % 4) * 70])
        @endforeach
    </div>

    <p id="product-empty" class="mt-8 hidden rounded-xl border border-dashed border-slate-300 p-8 text-center text-slate-500">
        {{ __('ui.products.empty') }}
    </p>
</section>
