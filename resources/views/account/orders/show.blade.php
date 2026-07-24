@extends('layouts.app')

@section('title', 'Order #' . $order->order_number)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <a href="{{ route('account.orders.index') }}" class="inline-flex items-center text-sm text-indigo-600 hover:text-indigo-700 font-medium transition mb-6">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Back to Orders
    </a>

    <div class="lg:flex lg:items-center lg:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Order #{{ $order->order_number }}</h1>
            <p class="mt-1 text-sm text-gray-500">Placed on {{ $order->created_at->format('F d, Y') }}</p>
        </div>
        @php
            $statusColors = [
                'pending' => 'bg-yellow-100 text-yellow-800',
                'processing' => 'bg-blue-100 text-blue-800',
                'shipped' => 'bg-purple-100 text-purple-800',
                'delivered' => 'bg-green-100 text-green-800',
                'cancelled' => 'bg-red-100 text-red-800',
                'refunded' => 'bg-orange-100 text-orange-800',
            ];
            $statusColor = $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800';
        @endphp
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColor }}">{{ ucfirst($order->status) }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Order Items</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left py-3 px-6 text-sm font-semibold text-gray-600 whitespace-nowrap">Product</th>
                            <th class="text-left py-3 px-6 text-sm font-semibold text-gray-600 whitespace-nowrap">Price</th>
                            <th class="text-left py-3 px-6 text-sm font-semibold text-gray-600 whitespace-nowrap">Qty</th>
                            <th class="text-right py-3 px-6 text-sm font-semibold text-gray-600 whitespace-nowrap">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($order->items as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 sm:w-16 sm:h-16 rounded-lg bg-gradient-to-br from-indigo-100 to-purple-100 flex-shrink-0"></div>
                                        <span class="text-sm font-medium text-gray-900">{{ $item->product_name ?? $item->product->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-sm text-gray-600 whitespace-nowrap">ZMW {{ number_format($item->price, 2) }}</td>
                                <td class="py-4 px-6 text-sm text-gray-600 whitespace-nowrap">{{ $item->quantity }}</td>
                                <td class="py-4 px-6 text-sm font-medium text-gray-900 text-right whitespace-nowrap">ZMW {{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="text-gray-900 font-medium">ZMW {{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    @if($order->shipping > 0)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Shipping</span>
                            <span class="text-gray-900 font-medium">ZMW {{ number_format($order->shipping, 2) }}</span>
                        </div>
                    @endif
                    @if($order->tax > 0)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tax</span>
                            <span class="text-gray-900 font-medium">ZMW {{ number_format($order->tax, 2) }}</span>
                        </div>
                    @endif
                    @if($order->discount > 0)
                        <div class="flex justify-between text-green-600">
                            <span>Discount</span>
                            <span>-ZMW {{ number_format($order->discount, 2) }}</span>
                        </div>
                    @endif
                    <div class="border-t pt-3 flex justify-between text-base font-semibold text-gray-900">
                        <span>Total</span>
                        <span>ZMW {{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            @if($order->shipping_address)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Shipping Address</h3>
                    <div class="text-sm text-gray-600 space-y-1">
                        <p class="font-medium text-gray-900">{{ $order->shipping_address['name'] ?? '' }}</p>
                        <p>{{ $order->shipping_address['address'] ?? '' }}</p>
                        @if(!empty($order->shipping_address['address2']))
                            <p>{{ $order->shipping_address['address2'] }}</p>
                        @endif
                        <p>{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} {{ $order->shipping_address['zip'] ?? '' }}</p>
                        <p>{{ $order->shipping_address['country'] ?? '' }}</p>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Payment Method</h3>
                <p class="text-sm text-gray-600">{{ $order->payment_method ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
