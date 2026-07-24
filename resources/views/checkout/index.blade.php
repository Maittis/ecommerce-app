@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

    <form method="POST" action="{{ route('checkout.store') }}" class="lg:grid lg:grid-cols-5 lg:gap-10">
        @csrf

        <div class="lg:col-span-3 order-2 lg:order-1 mt-8 lg:mt-0">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
                <h3 class="text-lg font-semibold text-gray-900">Contact Information</h3>

                <div>
                    <label for="billing_email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="billing_email" id="billing_email" value="{{ old('billing_email', $user->email ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label for="billing_phone" class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input type="tel" name="billing_phone" id="billing_phone" value="{{ old('billing_phone', $user->phone ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-1">Shipping Address</label>
                    <textarea name="shipping_address" id="shipping_address" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">{{ old('shipping_address', $user->shipping_address ?? '') }}</textarea>
                </div>

                <div>
                    <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                    <div x-data="{ method: '{{ old('payment_method', 'airtel_money') }}' }">
                        <select name="payment_method" id="payment_method" x-model="method" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="airtel_money">Airtel Money</option>
                            <option value="cod">Cash on Delivery</option>
                        </select>
                        <div x-show="method === 'airtel_money'" class="mt-3 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <p class="text-sm font-medium text-green-800 mb-2">Pay with Airtel Money</p>
                            <p class="text-xs text-green-700 mb-3">Send payment to <strong>097 1234567</strong> (Airtel Money merchant) and enter your Airtel Money phone number below.</p>
                            <label for="payment_phone" class="block text-sm font-medium text-gray-700 mb-1">Your Airtel Money Number</label>
                            <input type="tel" name="payment_phone" id="payment_phone" value="{{ old('payment_phone') }}" placeholder="097XXXXXXX" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                            @error('payment_phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Order Notes <span class="text-gray-400">(optional)</span></label>
                    <textarea name="notes" id="notes" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mt-6">
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="text-gray-900 font-medium">ZMW {{ number_format($subtotal, 2) }}</span>
                    </div>
                    @if($coupon)
                        <div class="flex justify-between text-green-600">
                            <span>Discount ({{ $coupon['code'] }})</span>
                            <span>-ZMW {{ number_format($discount, 2) }}</span>
                        </div>
                    @endif
                    <div class="border-t pt-2 flex justify-between text-base font-semibold text-gray-900">
                        <span>Total</span>
                        <span>ZMW {{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <button type="submit" class="mt-6 w-full px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition text-base">Place Order</button>
            </div>
        </div>

        <div class="lg:col-span-2 order-1 lg:order-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h3>
                <div class="space-y-4">
                    @foreach($cartItems as $item)
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-lg bg-gradient-to-br from-indigo-100 to-purple-100 flex-shrink-0"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $item['name'] }}</p>
                                <p class="text-sm text-gray-500">Qty: {{ $item['quantity'] }}</p>
                            </div>
                            <p class="text-sm font-medium text-gray-900">ZMW {{ number_format($item['subtotal'], 2) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
