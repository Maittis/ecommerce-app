<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::published()->featured()->inStock()->latest()->take(8)->get();

        $categories = Category::active()->root()->ordered()->with('children', function ($q) {
            $q->active()->ordered();
        })->get();

        $latestProducts = Product::published()->inStock()->latest()->take(12)->get();

        return view('home', compact('featuredProducts', 'categories', 'latestProducts'));
    }
}
