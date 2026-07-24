<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::published()->inStock()->with('category', 'reviews');

        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->firstOrFail();
            $categoryIds = array_merge([$category->id], $category->getAllDescendantsIds());
            $query->whereIn('category_id', $categoryIds);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        $sort = $request->sort;
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price');
                break;
            case 'price_high':
                $query->orderByDesc('price');
                break;
            case 'name':
                $query->orderBy('name');
                break;
            case 'newest':
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::active()->root()->ordered()->with('children')->get();

        $view = $request->ajax() ? 'shop.grid' : 'shop.index';

        return view($view, compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::published()->where('slug', $slug)
            ->with(['category', 'reviews.user', 'reviews' => function ($q) {
                $q->approved()->latest();
            }])
            ->firstOrFail();

        $relatedProducts = Product::published()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->inStock()
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'relatedProducts'));
    }
}
