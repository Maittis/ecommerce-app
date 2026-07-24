@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Shopping Cart</h1>

    @if(empty($cartItems))
        <div class="text-center py-16">
            <svg class="mx-auto h-24 w-24 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z" />
            </svg>
            <p class="mt-6 text-xl text-gray-500">Your cart is empty</p>
            <a href="{{ route('shop.index') }}" class="mt-6 inline-block px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition">Continue Shopping</a>
        </div>
    @else
        <div class="lg:grid lg:grid-cols-3 lg:gap-10">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600 whitespace-nowrap">Product</th>
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600 whitespace-nowrap">Price</th>
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600 whitespace-nowrap">Qty</th>
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600 whitespace-nowrap">Total</th>
                                <th class="py-4 px-6"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($cartItems as $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-4">
                                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-lg bg-gradient-to-br from-indigo-100 to-purple-100 flex-shrink-0"></div>
                                            <a href="{{ route('shop.show', $item['slug']) }}" class="text-sm font-medium text-gray-900 hover:text-indigo-600 transition">{{ $item['name'] }}</a>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 text-sm text-gray-600 whitespace-nowrap">ZMW {{ number_format($item['price'], 2) }}</td>
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <form method="POST" action="{{ route('cart.update') }}" class="flex items-center" x-data="{ qty: {{ $item['quantity'] }} }">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="cart_key" value="{{ $item['cart_key'] }}">
                                            <button type="button" @click="qty = Math.max(1, qty - 1); $el.closest('form').submit()" class="px-2 py-1 border rounded-l hover:bg-gray-100 transition">-</button>
                                            <input type="number" name="quantity" x-model="qty" min="1" class="w-12 text-center border-x-0 py-1 text-sm" readonly>
                                            <button type="button" @click="qty = Math.min({{ $item['max_qty'] ?? 99 }}, qty + 1); $el.closest('form').submit()" class="px-2 py-1 border rounded-r hover:bg-gray-100 transition">+</button>
                                        </form>
                                    </td>
                                    <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap">ZMW {{ number_format($item['subtotal'], 2) }}</td>
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <form method="POST" action="{{ route('cart.remove', $item['cart_key']) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-gray-400 hover:text-red-500 transition">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <form method="POST" action="{{ route('cart.clear') }}" class="mt-4">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-sm text-red-500 hover:text-red-700 transition font-medium">Clear Cart</button>
                </form>
            </div>

            <div class="mt-8 lg:mt-0">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900">Order Summary</h3>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="text-gray-900 font-medium">ZMW {{ number_format($subtotal, 2) }}</span>
                    </div>

                    @if($coupon)
                        <div class="flex justify-between text-sm text-green-600">
                            <span>Discount ({{ $coupon['code'] }}) 
                                <form method="POST" action="{{ route('cart.coupon.remove') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-xs">remove</button>
                                </form>
                            </span>
                            <span>-ZMW {{ number_format($discount, 2) }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('cart.coupon') }}" class="flex gap-2">
                        @csrf
                        <input type="text" name="coupon_code" placeholder="Coupon code" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition">Apply</button>
                    </form>

                    <div class="border-t pt-4 flex justify-between text-base font-semibold text-gray-900">
                        <span>Total</span>
                        <span>ZMW {{ number_format($total, 2) }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="block w-full text-center px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition">Proceed to Checkout</a>

                    <a href="{{ route('shop.index') }}" class="block text-center text-sm text-indigo-600 hover:text-indigo-700 transition">Continue Shopping</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
