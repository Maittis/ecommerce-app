<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $cartItems = [];
        $subtotal = 0;

        if (!empty($cart)) {
            $productIds = collect($cart)->pluck('product_id')->toArray();
            $products = Product::published()->whereIn('id', $productIds)->get()->keyBy('id');

            foreach ($cart as $key => $item) {
                $product = $products->get($item['product_id']);
                if (!$product) {
                    continue;
                }

                $cartItem = [
                    'cart_key' => $key,
                    'product_id' => $item['product_id'],
                    'name' => $item['name'] ?? $product->name,
                    'price' => $item['price'] ?? $product->price,
                    'quantity' => $item['quantity'],
                    'image' => $item['image'] ?? $product->featured_image,
                    'slug' => $product->slug,
                    'stock' => $product->stock_quantity,
                    'max_qty' => $product->manage_stock ? $product->stock_quantity : 99,
                    'subtotal' => ($item['price'] ?? $product->price) * $item['quantity'],
                ];

                $cartItems[] = $cartItem;
                $subtotal += $cartItem['subtotal'];
            }
        }

        $coupon = session('coupon');
        $discount = 0;

        if ($coupon && isset($coupon['code'])) {
            $couponModel = Coupon::where('code', $coupon['code'])->first();
            if ($couponModel && $couponModel->is_valid) {
                $discount = $couponModel->calculateDiscount($subtotal);
            } else {
                session()->forget('coupon');
                $coupon = null;
            }
        }

        $total = max(0, $subtotal - $discount);

        return view('cart.index', compact('cartItems', 'subtotal', 'discount', 'total', 'coupon'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $product = Product::published()->findOrFail($request->product_id);

        $cart = session('cart', []);

        $existingKey = null;
        foreach ($cart as $key => $item) {
            if ($item['product_id'] == $request->product_id) {
                $existingKey = $key;
                break;
            }
        }

        if ($existingKey !== null) {
            $newQty = $cart[$existingKey]['quantity'] + $request->quantity;
            if ($product->manage_stock && $newQty > $product->stock_quantity) {
                return back()->with('error', 'Requested quantity exceeds available stock.');
            }
            $cart[$existingKey]['quantity'] = $newQty;
        } else {
            if ($product->manage_stock && $request->quantity > $product->stock_quantity) {
                return back()->with('error', 'Requested quantity exceeds available stock.');
            }
            $cart[] = [
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price,
                'name' => $product->name,
                'image' => $product->featured_image,
            ];
        }

        session(['cart' => $cart]);

        $totalItems = collect($cart)->sum('quantity');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "{$product->name} added to cart.",
                'cart_count' => $totalItems,
            ]);
        }

        return redirect()->route('cart.index')->with('success', "{$product->name} added to cart.");
    }

    public function update(Request $request)
    {
        $request->validate([
            'cart_key' => 'required',
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $cart = session('cart', []);

        if (!isset($cart[$request->cart_key])) {
            return back()->with('error', 'Cart item not found.');
        }

        $product = Product::find($cart[$request->cart_key]['product_id']);
        if ($product && $product->manage_stock && $request->quantity > $product->stock_quantity) {
            return back()->with('error', 'Requested quantity exceeds available stock.');
        }

        $cart[$request->cart_key]['quantity'] = $request->quantity;
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function remove($key)
    {
        $cart = session('cart', []);

        if (isset($cart[$key])) {
            unset($cart[$key]);
            $cart = array_values($cart);
            session(['cart' => $cart]);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    public function clear()
    {
        session()->forget(['cart', 'coupon']);

        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string',
        ]);

        $coupon = Coupon::valid()->where('code', $request->coupon_code)->first();

        if (!$coupon) {
            return back()->with('error', 'Invalid or expired coupon code.');
        }

        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Your cart is empty.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += ($item['price'] ?? 0) * $item['quantity'];
        }

        if ($coupon->minimum_amount && $subtotal < $coupon->minimum_amount) {
            return back()->with('error', "Minimum order amount of \${$coupon->minimum_amount} required.");
        }

        session(['coupon' => ['code' => $coupon->code, 'type' => $coupon->type, 'value' => $coupon->value]]);

        return redirect()->route('cart.index')->with('success', 'Coupon applied successfully.');
    }

    public function removeCoupon()
    {
        session()->forget('coupon');
        return redirect()->route('cart.index')->with('success', 'Coupon removed.');
    }
}
