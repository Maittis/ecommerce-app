@extends('layouts.app')

@section('title', 'Order Confirmation')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
    <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 mb-6">
        <svg class="h-10 w-10 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
    </div>

    <h1 class="text-3xl font-bold text-gray-900 mb-2">Thank you! Your order has been placed.</h1>
    <p class="text-lg text-gray-500 mb-8">Order #{{ $order->id }}</p>

    @if($order->payment_method === 'airtel_money' && $order->payment_status === 'pending')
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-6 mb-8 text-left">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-amber-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" /></svg>
                <div>
                    <h3 class="text-base font-semibold text-amber-800 mb-1">Complete Your Payment</h3>
                    <p class="text-sm text-amber-700 mb-3">Send <strong>ZMW {{ number_format($order->total, 2) }}</strong> via Airtel Money to:</p>
                    <div class="bg-white border border-amber-300 rounded-lg p-4 mb-3">
                        <p class="text-sm text-gray-600">Merchant Name: <strong class="text-gray-900">Shop Name</strong></p>
                        <p class="text-sm text-gray-600">Airtel Money Number: <strong class="text-gray-900">097 1234567</strong></p>
                        <p class="text-sm text-gray-600">Reference: <strong class="text-gray-900">ORD-{{ $order->id }}</strong></p>
                        <p class="text-sm text-gray-600">Amount: <strong class="text-gray-900">ZMW {{ number_format($order->total, 2) }}</strong></p>
                    </div>
                    <p class="text-xs text-amber-600">Your order will be processed once payment is confirmed. You will be notified via email.</p>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto text-left">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left py-3 px-6 text-sm font-semibold text-gray-600 whitespace-nowrap">Item</th>
                    <th class="text-left py-3 px-6 text-sm font-semibold text-gray-600 whitespace-nowrap">Qty</th>
                    <th class="text-right py-3 px-6 text-sm font-semibold text-gray-600 whitespace-nowrap">Price</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($order->items as $item)
                    <tr>
                        <td class="py-3 px-6 text-sm text-gray-900">{{ $item->product->name ?? $item->name }}</td>
                        <td class="py-3 px-6 text-sm text-gray-600 whitespace-nowrap">{{ $item->quantity }}</td>
                        <td class="py-3 px-6 text-sm text-gray-900 text-right whitespace-nowrap">ZMW {{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-50 border-t border-gray-200">
                <tr>
                    <td colspan="2" class="py-3 px-6 text-sm font-semibold text-gray-900 text-right whitespace-nowrap">Total</td>
                    <td class="py-3 px-6 text-sm font-semibold text-gray-900 text-right whitespace-nowrap">ZMW {{ number_format($order->total, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <a href="{{ route('shop.index') }}" class="mt-8 inline-block px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition">Continue Shopping</a>
</div>
@endsection
