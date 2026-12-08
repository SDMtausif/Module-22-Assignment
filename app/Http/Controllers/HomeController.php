<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'sliders' => Slider::all(),
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'latestProducts' => Product::latest('id')->take(8)->get(),
            'featuredProducts' => Product::where('is_featured', true)->take(8)->get(),
        ]);
    }
}
