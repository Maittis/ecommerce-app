<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $cartItems = [];
        $subtotal = 0;
        $productIds = collect($cart)->pluck('product_id')->toArray();
        $products = Product::published()->whereIn('id', $productIds)->get()->keyBy('id');

        foreach ($cart as $key => $item) {
            $product = $products->get($item['product_id']);
            if (!$product) {
                continue;
            }
            $price = $item['price'] ?? $product->price;
            $lineTotal = $price * $item['quantity'];
            $cartItems[] = [
                'cart_key' => $key,
                'product_id' => $item['product_id'],
                'name' => $item['name'] ?? $product->name,
                'price' => $price,
                'quantity' => $item['quantity'],
                'image' => $item['image'] ?? $product->featured_image,
                'slug' => $product->slug,
                'subtotal' => $lineTotal,
                'manage_stock' => $product->manage_stock,
                'stock_quantity' => $product->stock_quantity,
            ];
            $subtotal += $lineTotal;
        }

        $coupon = session('coupon');
        $discount = 0;
        if ($coupon && isset($coupon['code'])) {
            $couponModel = Coupon::where('code', $coupon['code'])->first();
            if ($couponModel && $couponModel->is_valid) {
                $discount = $couponModel->calculateDiscount($subtotal);
            }
        }

        $total = max(0, $subtotal - $discount);

        $user = auth()->user();

        return view('checkout.index', compact('cartItems', 'subtotal', 'discount', 'total', 'coupon', 'user'));
    }

    public function store(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'billing_email' => 'required|email',
            'billing_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'payment_method' => 'required|string',
            'payment_phone' => 'nullable|string|max:20|required_if:payment_method,airtel_money',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $subtotal = 0;
            $productIds = collect($cart)->pluck('product_id')->toArray();
            $products = Product::published()->whereIn('id', $productIds)->get()->keyBy('id');

            foreach ($cart as $item) {
                $product = $products->get($item['product_id']);
                if (!$product) {
                    throw new \Exception("Product #{$item['product_id']} not found.");
                }

                $subtotal += ($item['price'] ?? $product->price) * $item['quantity'];

                if ($product->manage_stock) {
                    if (!$product->decreaseStock($item['quantity'])) {
                        throw new \Exception("Insufficient stock for '{$product->name}'.");
                    }
                }
            }

            $coupon = session('coupon');
            $discount = 0;
            $couponCode = null;

            if ($coupon && isset($coupon['code'])) {
                $couponModel = Coupon::where('code', $coupon['code'])->first();
                if ($couponModel && $couponModel->is_valid) {
                    $discount = $couponModel->calculateDiscount($subtotal);
                    $couponCode = $couponModel->code;
                    $couponModel->increment('used_count');
                }
            }

            $total = max(0, $subtotal - $discount);
            $paymentMethod = $request->payment_method;
            $paymentStatus = $paymentMethod === 'airtel_money' ? 'pending' : 'paid';

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'status' => $paymentMethod === 'airtel_money' ? 'pending_payment' : 'pending',
                'total' => $total,
                'tax_amount' => 0,
                'shipping_amount' => 0,
                'discount_amount' => $discount,
                'coupon_code' => $couponCode,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'payment_phone' => $request->payment_phone,
                'shipping_address' => $request->shipping_address,
                'billing_email' => $request->billing_email,
                'billing_phone' => $request->billing_phone,
                'notes' => $request->notes,
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'] ?? $products->get($item['product_id'])->price,
                ]);
            }

            session()->forget(['cart', 'coupon']);

            DB::commit();

            return redirect()->route('orders.confirmation', $order->id)
                ->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout failed: ' . $e->getMessage());
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}
