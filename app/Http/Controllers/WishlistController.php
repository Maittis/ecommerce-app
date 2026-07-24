<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = auth()->user()->wishlists()->with('product.category')->latest()->get();

        return view('wishlist.index', compact('wishlists'));
    }

    public function toggle(Request $request, $productId)
    {
        $product = Product::published()->findOrFail($productId);
        $user = auth()->user();

        if ($user->isInWishlist($productId)) {
            $user->removeFromWishlist($productId);
            $message = "{$product->name} removed from wishlist.";
            $added = false;
        } else {
            $user->addToWishlist($productId);
            $message = "{$product->name} added to wishlist.";
            $added = true;
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'added' => $added,
                'wishlist_count' => auth()->user()->wishlist_count,
            ]);
        }

        return back()->with('success', $message);
    }

    public function remove(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        auth()->user()->removeFromWishlist($productId);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "{$product->name} removed from wishlist.",
                'wishlist_count' => auth()->user()->wishlist_count,
            ]);
        }

        return back()->with('success', "{$product->name} removed from wishlist.");
    }
}
