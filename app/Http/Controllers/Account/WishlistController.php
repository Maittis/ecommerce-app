<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = auth()->user()->wishlists()
            ->with('product.category', 'product.reviews')
            ->latest()
            ->paginate(12);

        return view('account.wishlist.index', compact('wishlists'));
    }
}
