<section id="products" class="mx-auto max-w-6xl px-4 py-16">
    <h2 class="text-3xl font-bold">Our Products</h2>
    <p class="mt-2 text-gray-600">Software · Web Application · Android Application · Game Development</p>

    <div class="mt-6 flex flex-wrap items-center gap-3">
        <span class="text-sm font-semibold">Platform</span>
        <div id="platform-filter" class="flex flex-wrap gap-2">
            <button type="button" data-platform="all" class="platform-pill btn btn-dark !py-1.5">Semua</button>
            @foreach (config('company.platforms') as $key => $label)
                <button type="button" data-platform="{{ $key }}" class="platform-pill btn btn-outline !py-1.5">{{ $label }}</button>
            @endforeach
        </div>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <label for="category-filter" class="text-sm font-semibold">Kategori</label>
        <select id="category-filter" class="rounded-md border border-gray-400 bg-white px-3 py-2 text-sm">
            <option value="all">Semua Kategori</option>
            @foreach (config('company.categories') as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
        </select>
        <span class="text-xs text-gray-500">Filter platform + kategori dapat dipakai bersamaan</span>
    </div>

    <div id="product-grid" class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>

    <p id="product-empty" class="mt-8 hidden rounded-lg border border-dashed border-gray-300 p-8 text-center text-gray-500">
        Belum ada produk yang cocok dengan filter ini.
    </p>
</section>
