<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::latest()->take(8)->get();
        $featured = Product::where('is_featured', true)->take(4)->get();
        $categories = Category::all();
        return view('home', compact('products', 'featured', 'categories'));
    }
}
