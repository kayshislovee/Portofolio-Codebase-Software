<article class="product-card lift reveal flex h-full flex-col overflow-hidden rounded-xl border border-blue-100 bg-white"
         style="--reveal-delay: {{ $delay ?? 0 }}ms"
         data-platforms="{{ implode(',', $product->platforms ?? []) }}"
         data-category="{{ $product->category }}">
    <div class="relative">
        @include('partials.product-visual', ['product' => $product, 'class' => 'h-28 w-full sm:h-44'])
        <span class="absolute left-2 top-2 inline-flex items-center gap-1 rounded-md bg-blue-600 px-1.5 py-0.5 text-[10px] font-semibold text-white sm:left-3 sm:top-3 sm:gap-1.5 sm:px-2.5 sm:py-1 sm:text-xs">
            <svg class="h-2.5 w-2.5 sm:h-3 sm:w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 18V6m-6 6h12"/></svg>
            {{ $product->genre }}
        </span>
    </div>

    <div class="flex flex-1 flex-col p-3 sm:p-4">
        <p class="h-4 text-[10px] font-semibold uppercase tracking-wide text-blue-600 sm:text-xs">{{ $product->category_label }}</p>
        <h3 class="mt-1 line-clamp-2 h-10 text-sm font-bold sm:h-14 sm:text-lg">{{ $product->localized_name }}</h3>
        <p class="mt-1 line-clamp-2 h-8 text-xs text-slate-600 sm:h-10 sm:text-sm">{{ $product->localized_short_description }}</p>
        <p class="mt-2 h-4 truncate text-[10px] text-slate-400 sm:text-xs">{{ __('ui.card.platform') }}: {{ implode(' · ', $product->platform_labels) }}</p>

        <p class="mt-3 mb-3 flex items-center gap-1.5 text-sm font-bold text-ink sm:text-lg">
            <svg class="h-3.5 w-3.5 shrink-0 text-blue-600 sm:h-4 sm:w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12l-8 8-9-9V4h7l10 8z"/><circle cx="7.5" cy="7.5" r="1"/></svg>
            {{ $product->formatted_price }}
        </p>

        <a href="{{ route('products.show', $product) }}" class="btn btn-outline mt-auto w-full justify-center !px-2 !py-1.5 !text-xs sm:!px-5 sm:!py-2.5 sm:!text-sm">
            {{ __('ui.card.view') }}
            <svg class="h-3 w-3 sm:h-4 sm:w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>

        <div class="mt-2 sm:mt-2.5">
            @include('partials.store-badges', ['product' => $product, 'compact' => true])
        </div>
    </div>
</article>
