<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->when($request->query('brand'), fn ($query, $slug) => $query->whereRelation('brand', 'slug', $slug))
            ->when($request->query('category'), fn ($query, $slug) => $query->whereRelation('category', 'slug', $slug))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Product $product): View
    {
        return view('products.show', ['product' => $product->load('brand', 'category')]);
    }
}
