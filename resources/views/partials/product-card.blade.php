<article class="product-card lift reveal flex h-full flex-col overflow-hidden rounded-lg border border-blue-100 bg-white"
         style="--reveal-delay: {{ $delay ?? 0 }}ms"
         data-platforms="{{ implode(',', $product->platforms ?? []) }}"
         data-category="{{ $product->category }}">
    <div class="relative">
        @include('partials.product-visual', ['product' => $product, 'class' => 'h-44 w-full'])
        <span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-md bg-blue-600 px-2.5 py-1 text-xs font-semibold text-white">
            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 18V6m-6 6h12"/></svg>
            {{ $product->genre }}
        </span>
    </div>

    <div class="flex flex-1 flex-col p-4">
        <p class="h-4 text-xs font-semibold uppercase tracking-wide text-blue-600">{{ $product->category_label }}</p>
        <h3 class="mt-1 line-clamp-2 h-14 text-lg font-bold">{{ $product->name }}</h3>
        <p class="mt-1 line-clamp-2 h-10 text-sm text-slate-600">{{ $product->short_description }}</p>
        <p class="mt-2 h-4 text-xs text-slate-400">Platform: {{ implode(' · ', $product->platform_labels) }}</p>

        <p class="mt-3 flex items-center gap-1.5 text-lg font-bold text-ink">
            <svg class="h-4 w-4 shrink-0 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12l-8 8-9-9V4h7l10 8z"/><circle cx="7.5" cy="7.5" r="1"/></svg>
            {{ $product->formatted_price }}
        </p>

        <a href="{{ route('products.show', $product) }}" class="btn btn-outline mt-auto w-full justify-center">
            View Details
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>

        @if ($product->app_store_url || $product->play_store_url)
            <div class="mt-2.5">
                @include('partials.store-badges', ['product' => $product])
            </div>
        @endif
    </div>
</article>
