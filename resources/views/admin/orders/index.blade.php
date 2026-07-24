@extends('admin.layouts.app')
@section('title', 'Orders')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="p-6 border-b border-gray-200">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="relative flex-1 max-w-md">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search orders..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <select name="status" class="border border-gray-300 rounded-lg text-sm px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">All Statuses</option>
                @foreach($statuses ?? [] as $value => $label)
                    <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="border border-gray-300 rounded-lg text-sm px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="border border-gray-300 rounded-lg text-sm px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-6 py-3 font-medium text-gray-500">Order #</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Customer</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Items</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Total</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Status</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Date</th>
                    <th class="px-6 py-3 font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($orders ?? [] as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">#{{ $order->order_number ?? $order->id }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $order->user->name ?? $order->customer_name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $order->items_count ?? $order->items->count() ?? 0 }}</td>
                        <td class="px-6 py-4 text-gray-900 font-medium">ZMW {{ number_format($order->total ?? $order->grand_total ?? 0, 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $order->status === 'completed' || $order->status === 'delivered' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $order->status === 'shipped' ? 'bg-purple-100 text-purple-800' : '' }}
                                {{ $order->status === 'pending_payment' ? 'bg-orange-100 text-orange-800' : '' }}">
                                {{ str_replace('_', ' ', ucfirst($order->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($orders ?? '', 'links'))
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    const statusSelect = document.querySelector('select[name="status"]');
    const dateFrom = document.querySelector('input[name="date_from"]');
    const dateTo = document.querySelector('input[name="date_to"]');
    let debounceTimer;

    function filterOrders() {
        const params = new URLSearchParams(window.location.search);
        if (searchInput.value) params.set('search', searchInput.value);
        else params.delete('search');
        if (statusSelect.value) params.set('status', statusSelect.value);
        else params.delete('status');
        if (dateFrom.value) params.set('date_from', dateFrom.value);
        else params.delete('date_from');
        if (dateTo.value) params.set('date_to', dateTo.value);
        else params.delete('date_to');
        params.delete('page');
        window.location.search = params.toString();
    }

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(filterOrders, 400);
    });
    statusSelect.addEventListener('change', filterOrders);
    dateFrom.addEventListener('change', filterOrders);
    dateTo.addEventListener('change', filterOrders);
});
</script>
@endpush
