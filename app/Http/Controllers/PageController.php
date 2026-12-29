<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\Product;

class PageController extends Controller
{
    public function home()
    {
        return view('home', [
            'products' => Product::latest()->get(),
            'partners' => Partner::all(),
        ]);
    }

    public function show(Product $product)
    {
        return view('products.show', [
            'product' => $product,
            'otherProducts' => Product::whereKeyNot($product->getKey())->latest()->get(),
        ]);
    }
}
