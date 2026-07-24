@extends('admin.layouts.app')
@section('title', 'User: ' . $user->name)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6 text-center">
                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto">
                    <span class="text-xl font-bold text-indigo-600">{{ substr($user->name, 0, 1) }}</span>
                </div>
                <h2 class="mt-4 text-lg font-semibold text-gray-900">{{ $user->name }}</h2>
                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                <p class="mt-2">
                    @if($user->is_admin ?? false)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">Admin</span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Customer</span>
                    @endif
                    @if($user->is_active ?? true)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 ml-1">Active</span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 ml-1">Inactive</span>
                    @endif
                </p>
            </div>
            <div class="border-t border-gray-200 divide-y divide-gray-200">
                <div class="px-6 py-3 flex justify-between">
                    <span class="text-sm text-gray-500">Member Since</span>
                    <span class="text-sm font-medium text-gray-900">{{ $user->created_at->format('M d, Y') }}</span>
                </div>
                <div class="px-6 py-3 flex justify-between">
                    <span class="text-sm text-gray-500">Total Orders</span>
                    <span class="text-sm font-medium text-gray-900">{{ $user->orders_count ?? $user->orders->count() ?? 0 }}</span>
                </div>
                <div class="px-6 py-3 flex justify-between">
                    <span class="text-sm text-gray-500">Total Spent</span>
                    <span class="text-sm font-medium text-gray-900">ZMW {{ number_format($user->total_spent ?? 0, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Permissions</h2>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                    <form method="POST" action="{{ route('admin.users.role', $user) }}">
                        @csrf
                        @method('PATCH')
                        <div class="flex space-x-2">
                            <select name="role" class="flex-1 border border-gray-300 rounded-lg text-sm px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                                @foreach($roles as $role)
                                    <option value="{{ $role }}" {{ $user->role === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition">Update</button>
                        </div>
                    </form>
                    <p class="mt-1 text-xs text-gray-500">
                        <strong>Customer</strong> — storefront only &middot;
                        <strong>Manager</strong> — products &amp; orders &middot;
                        <strong>Admin</strong> — full access
                    </p>
                </div>

                <div class="border-t pt-4">
                    <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}">
                        @csrf
                        @method('PATCH')
                        @if($user->is_active ?? true)
                            <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition">Deactivate User</button>
                        @else
                            <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-green-700 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition">Activate User</button>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Recent Orders</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-left">
                            <th class="px-6 py-3 font-medium text-gray-500">Order #</th>
                            <th class="px-6 py-3 font-medium text-gray-500">Total</th>
                            <th class="px-6 py-3 font-medium text-gray-500">Status</th>
                            <th class="px-6 py-3 font-medium text-gray-500">Date</th>
                            <th class="px-6 py-3 font-medium text-gray-500"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse(($user->orders ?? [])->take(10) as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-900">#{{ $order->order_number ?? $order->id }}</td>
                                <td class="px-6 py-4 text-gray-900 font-medium">ZMW {{ number_format($order->total ?? $order->grand_total ?? 0, 2) }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                        {{ $order->status === 'shipped' ? 'bg-purple-100 text-purple-800' : '' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-500">{{ $order->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">No orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
