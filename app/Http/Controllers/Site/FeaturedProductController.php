<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\FeaturedProduct;

class FeaturedProductController extends Controller
{
    public function index()
    {
        return view('site.products.index', ['products' => FeaturedProduct::published()->ordered()->paginate(4)]);
    }

    public function show(string $slug)
    {
        return view('site.products.show', ['product' => FeaturedProduct::published()->where('slug', $slug)->firstOrFail()]);
    }
}
