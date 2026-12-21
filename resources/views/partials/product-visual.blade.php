{{-- Gambar produk, atau placeholder gradient bila belum ada gambar. Param: $product, $class --}}
@if ($product->image)
    <img src="{{ asset($product->image) }}" alt="{{ $product->localized_name }}" class="{{ $class ?? '' }} object-cover">
@else
    <div class="{{ $class ?? '' }} flex items-center justify-center bg-gradient-to-br from-gray-200 to-blue-100 text-2xl font-bold text-gray-500">
        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($product->localized_name, 0, 2)) }}
    </div>
@endif
