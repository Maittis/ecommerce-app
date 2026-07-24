@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Orders</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $orderCount ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-800 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
            </div>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="mt-4 inline-block text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-500">View all orders</a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Revenue</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">ZMW {{ number_format($revenue ?? 0, 2) }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">ZMW {{ number_format($todayRevenue ?? 0, 2) }} today</p>
            </div>
            <div class="w-12 h-12 bg-green-100 dark:bg-green-800 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600 dark:text-green-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Products</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $productCount ?? 0 }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $publishedProducts ?? 0 }} published</p>
            </div>
            <div class="w-12 h-12 bg-amber-100 dark:bg-amber-800 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-amber-600 dark:text-amber-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
            </div>
        </div>
        <a href="{{ route('admin.products.index') }}" class="mt-4 inline-block text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-500">Manage products</a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Users</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $userCount ?? 0 }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $customerCount ?? 0 }} customers</p>
            </div>
            <div class="w-12 h-12 bg-rose-100 dark:bg-rose-800 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-rose-600 dark:text-rose-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" /></svg>
            </div>
        </div>
        <a href="{{ route('admin.users.index') }}" class="mt-4 inline-block text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-500">Manage users</a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-3">
        <h3 class="text-xs font-semibold text-gray-900 dark:text-gray-100 mb-1">Revenue (30d)</h3>
        <div class="h-16"><canvas id="revenueChart"></canvas></div>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-3">
        <h3 class="text-xs font-semibold text-gray-900 dark:text-gray-100 mb-1">Orders (30d)</h3>
        <div class="h-16"><canvas id="ordersChart"></canvas></div>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-3">
        <h3 class="text-xs font-semibold text-gray-900 dark:text-gray-100 mb-1">Orders by Status</h3>
        <div class="h-16"><canvas id="statusPieChart"></canvas></div>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-3">
        <h3 class="text-xs font-semibold text-gray-900 dark:text-gray-100 mb-1">Revenue by Category</h3>
        <div class="h-16"><canvas id="categoryPieChart"></canvas></div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Orders</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700 text-left">
                        <th class="px-6 py-3 font-medium text-gray-500 dark:text-gray-300">Order #</th>
                        <th class="px-6 py-3 font-medium text-gray-500 dark:text-gray-300">Customer</th>
                        <th class="px-6 py-3 font-medium text-gray-500 dark:text-gray-300">Items</th>
                        <th class="px-6 py-3 font-medium text-gray-500 dark:text-gray-300">Total</th>
                        <th class="px-6 py-3 font-medium text-gray-500 dark:text-gray-300">Status</th>
                        <th class="px-6 py-3 font-medium text-gray-500 dark:text-gray-300">Date</th>
                        <th class="px-6 py-3 font-medium text-gray-500 dark:text-gray-300"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($recentOrders ?? [] as $order)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#{{ $order->order_number ?? $order->id }}</td>
                            <td class="px-6 py-4 text-gray-700 dark:text-gray-300">{{ $order->user->name ?? $order->customer_name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-gray-700 dark:text-gray-300">{{ $order->items_count ?? $order->items->count() ?? 0 }}</td>
                            <td class="px-6 py-4 text-gray-900 dark:text-white font-medium">ZMW {{ number_format($order->total ?? $order->grand_total ?? 0, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $order->status === 'completed' || $order->status === 'delivered' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : '' }}
                                    {{ $order->status === 'processing' ? 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200' : '' }}
                                    {{ $order->status === 'pending' ? 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200' : '' }}
                                    {{ $order->status === 'cancelled' ? 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200' : '' }}
                                    {{ $order->status === 'shipped' ? 'bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200' : '' }}
                                    {{ $order->status === 'pending_payment' ? 'bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200' : '' }}">
                                    {{ str_replace('_', ' ', ucfirst($order->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 font-medium">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">No orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Top Products</h2>
        </div>
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($topProducts ?? [] as $product)
                <div class="px-6 py-4 flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-lg overflow-hidden flex-shrink-0">
                        @if($product->featured_image)
                            <img src="{{ asset('storage/' . $product->featured_image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 dark:text-gray-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $product->name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $product->total_qty }} sold · ZMW {{ number_format($product->total_revenue, 2) }}</p>
                    </div>
                </div>
            @empty
                <div class="px-6 py-12 text-center text-gray-500 dark:text-gray-400 text-sm">No sales data yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const colorPalette = ['#6366f1', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#14b8a6', '#f97316'];

    // Revenue Chart
    const revCtx = document.getElementById('revenueChart');
    if (revCtx) {
        const revData = @json($revenueChart);
        new Chart(revCtx, {
            type: 'line',
            data: {
                labels: Object.keys(revData),
                datasets: [{
                    label: 'Revenue ($)',
                    data: Object.values(revData),
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { maxTicksLimit: 8, font: { size: 10 } } },
                    y: { ticks: { callback: v => '$' + v, font: { size: 10 } } }
                }
            }
        });
    }

    // Orders Chart
    const ordCtx = document.getElementById('ordersChart');
    if (ordCtx) {
        const ordData = @json($ordersChart);
        new Chart(ordCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(ordData),
                datasets: [{
                    label: 'Orders',
                    data: Object.values(ordData),
                    backgroundColor: '#10b981',
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { maxTicksLimit: 8, font: { size: 10 } } },
                    y: { ticks: { stepSize: 1, font: { size: 10 } } }
                }
            }
        });
    }

    // Status Pie Chart
    const statusCtx = document.getElementById('statusPieChart');
    if (statusCtx) {
        const statusData = @json($ordersByStatus);
        const labels = Object.keys(statusData).map(s => s.charAt(0).toUpperCase() + s.slice(1));
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: Object.values(statusData),
                    backgroundColor: colorPalette.slice(0, labels.length),
                    borderWidth: 2,
                    borderColor: '#fff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { font: { size: 9 }, padding: 6, boxWidth: 10 } }
                }
            }
        });
    }

    // Category Pie Chart
    const catCtx = document.getElementById('categoryPieChart');
    if (catCtx) {
        const catData = @json($revenueByCategory);
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(catData),
                datasets: [{
                    data: Object.values(catData),
                    backgroundColor: colorPalette.slice(0, Object.keys(catData).length),
                    borderWidth: 2,
                    borderColor: '#fff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { font: { size: 9 }, padding: 6, boxWidth: 10 } }
                }
            }
        });
    }
});
</script>
@endpush
