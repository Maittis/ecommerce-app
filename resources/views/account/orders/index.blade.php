@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">My Orders</h1>

    @if($orders->count() === 0)
        <div class="text-center py-16">
            <svg class="mx-auto h-24 w-24 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
            <p class="mt-6 text-xl text-gray-500">No orders yet</p>
            <p class="mt-2 text-gray-400">Start shopping and your orders will appear here.</p>
            <a href="{{ route('shop.index') }}" class="mt-6 inline-block px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition">Browse Products</a>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600">Order Number</th>
                            <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600">Date</th>
                            <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600">Items</th>
                            <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600">Total</th>
                            <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600">Status</th>
                            <th class="py-4 px-6 text-sm font-semibold text-gray-600">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($orders as $order)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-4 px-6 text-sm font-medium text-gray-900">#{{ $order->order_number }}</td>
                                <td class="py-4 px-6 text-sm text-gray-600">{{ $order->created_at->format('M d, Y') }}</td>
                                <td class="py-4 px-6 text-sm text-gray-600">{{ $order->items->count() }}</td>
                                <td class="py-4 px-6 text-sm font-medium text-gray-900">ZMW {{ number_format($order->total, 2) }}</td>
                                <td class="py-4 px-6">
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
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColor }}">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td class="py-4 px-6">
                                    <a href="{{ route('account.orders.show', $order) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
