<article class="product-card flex flex-col overflow-hidden rounded-xl border border-gray-300 bg-white"
         data-platforms="{{ implode(',', $product->platforms ?? []) }}"
         data-category="{{ $product->category }}">
    <div class="relative">
        @include('partials.product-visual', ['product' => $product, 'class' => 'h-44 w-full'])
        <span class="absolute left-3 top-3 rounded-full bg-ink px-3 py-1 text-xs font-semibold text-white">{{ $product->genre }}</span>
    </div>
    <div class="flex flex-1 flex-col p-4">
        <p class="text-xs font-semibold uppercase text-brand">{{ $product->category_label }}</p>
        <h3 class="mt-1 text-lg font-bold">{{ $product->name }}</h3>
        <p class="mt-1 line-clamp-2 text-sm text-gray-600">{{ $product->short_description }}</p>
        <p class="mt-2 text-xs text-gray-500">Platform: {{ implode(' · ', $product->platform_labels) }}</p>
        <a href="{{ route('products.show', $product) }}" class="btn btn-outline mt-4 self-start">View Details</a>
    </div>
</article>
