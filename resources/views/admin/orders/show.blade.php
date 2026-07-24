@extends('admin.layouts.app')
@section('title', 'Order #' . ($order->order_number ?? $order->id))

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Order Items</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700 text-left">
                            <th class="px-6 py-3 font-medium text-gray-500 dark:text-gray-300">Product</th>
                            <th class="px-6 py-3 font-medium text-gray-500 dark:text-gray-300">Price</th>
                            <th class="px-6 py-3 font-medium text-gray-500 dark:text-gray-300">Qty</th>
                            <th class="px-6 py-3 font-medium text-gray-500 dark:text-gray-300">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($order->items ?? [] as $item)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded overflow-hidden">
                                            @if($item->product && $item->product->featured_image)
                                                <img src="{{ asset('storage/' . $item->product->featured_image) }}" alt="{{ $item->name ?? $item->product->name }}" class="w-full h-full object-cover">
                                            @endif
                                        </div>
                                        <span class="font-medium text-gray-900 dark:text-white">{{ $item->name ?? $item->product->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-700 dark:text-gray-300">ZMW {{ number_format($item->price, 2) }}</td>
                                <td class="px-6 py-4 text-gray-700 dark:text-gray-300">{{ $item->quantity }}</td>
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">ZMW {{ number_format($item->total ?? ($item->price * $item->quantity), 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-700 dark:text-gray-300">Subtotal</td>
                            <td class="px-6 py-3 font-medium text-gray-900 dark:text-white">ZMW {{ number_format($order->subtotal ?? 0, 2) }}</td>
                        </tr>
                        @if($order->shipping_cost > 0)
                            <tr>
                                <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-700 dark:text-gray-300">Shipping</td>
                                <td class="px-6 py-3 font-medium text-gray-900 dark:text-white">ZMW {{ number_format($order->shipping_cost, 2) }}</td>
                            </tr>
                        @endif
                        @if($order->tax > 0)
                            <tr>
                                <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-700 dark:text-gray-300">Tax</td>
                                <td class="px-6 py-3 font-medium text-gray-900 dark:text-white">ZMW {{ number_format($order->tax, 2) }}</td>
                            </tr>
                        @endif
                        @if($order->discount > 0)
                            <tr>
                                <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-700 dark:text-gray-300">Discount</td>
                                <td class="px-6 py-3 font-medium text-red-600 dark:text-red-400">-ZMW {{ number_format($order->discount, 2) }}</td>
                            </tr>
                        @endif
                        <tr class="border-t border-gray-200 dark:border-gray-600">
                            <td colspan="3" class="px-6 py-3 text-right text-sm font-semibold text-gray-900 dark:text-white">Total</td>
                            <td class="px-6 py-3 font-bold text-gray-900 dark:text-white">ZMW {{ number_format($order->total ?? $order->grand_total ?? 0, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Order Timeline</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($order->timeline ?? $order->statusHistories ?? [] as $entry)
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0 w-2 h-2 mt-2 rounded-full {{ $entry->status === 'completed' ? 'bg-green-500' : ($entry->status === 'cancelled' ? 'bg-red-500' : 'bg-gray-400') }}"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ ucfirst($entry->status) }}</p>
                                <p class="text-xs text-gray-500">{{ $entry->created_at->format('M d, Y g:i A') }}</p>
                                @if($entry->notes)
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $entry->notes }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 dark:text-gray-400">Order placed on {{ $order->created_at->format('M d, Y g:i A') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Customer</h2>
            </div>
            <div class="p-6 space-y-3">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Name</p>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $order->user->name ?? $order->customer_name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Email</p>
                    <p class="text-sm text-gray-900 dark:text-gray-300">{{ $order->user->email ?? $order->customer_email ?? 'N/A' }}</p>
                </div>
                @if($order->user)
                    <a href="{{ route('admin.users.show', $order->user) }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 font-medium">View Profile</a>
                @endif
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Payment</h2>
            </div>
            <div class="p-6 space-y-3">
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Method</p>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ str_replace('_', ' ', ucfirst($order->payment_method ?? 'N/A')) }}</p>
                </div>
                @if($order->payment_phone)
                    <div>
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Mobile Money Number</p>
                        <p class="text-sm text-gray-900 dark:text-white">{{ $order->payment_phone }}</p>
                    </div>
                @endif
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Payment Status</p>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        {{ $order->payment_status === 'paid' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : '' }}
                        {{ $order->payment_status === 'pending' ? 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200' : '' }}
                        {{ $order->payment_status === 'failed' ? 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200' : '' }}">
                        {{ ucfirst($order->payment_status ?? 'N/A') }}
                    </span>
                </div>
                @if($order->payment_status === 'pending')
                    <form method="POST" action="{{ route('admin.orders.mark-paid', $order) }}">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition">Mark as Paid</button>
                    </form>
                @endif
            </div>
        </div>

        @if($order->shipping_address)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Shipping</h2>
                </div>
                <div class="p-6">
                    <p class="text-sm text-gray-900 dark:text-gray-300 whitespace-pre-line">{{ $order->shipping_address }}</p>
                </div>
            </div>
        @endif

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Update Status</h2>
            </div>
            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="p-6 space-y-4">
                @csrf
                @method('PATCH')
                <select name="status" class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                    @foreach(['pending_payment' => 'Pending Payment', 'pending' => 'Pending', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled', 'refunded' => 'Refunded'] as $value => $label)
                        <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition">Update</button>
            </form>
        </div>
    </div>
</div>
@endsection
