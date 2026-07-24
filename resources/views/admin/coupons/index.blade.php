@extends('admin.layouts.app')
@section('title', 'Coupons')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="p-6 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex-1 flex flex-col sm:flex-row gap-4">
            <div class="relative flex-1 max-w-md">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search coupons..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <select name="type" class="border border-gray-300 rounded-lg text-sm px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">All Types</option>
                <option value="percentage" {{ request('type') === 'percentage' ? 'selected' : '' }}>Percentage</option>
                <option value="fixed" {{ request('type') === 'fixed' ? 'selected' : '' }}>Fixed</option>
            </select>
            <select name="is_active" class="border border-gray-300 rounded-lg text-sm px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">All Status</option>
                <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <a href="{{ route('admin.coupons.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Add Coupon
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-6 py-3 font-medium text-gray-500">Code</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Type</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Value</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Min Amount</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Usage</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Expires</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Status</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($coupons as $coupon)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $coupon->code }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $coupon->type === 'percentage' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                {{ ucfirst($coupon->type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-900 font-medium">
                            {{ $coupon->type === 'percentage' ? $coupon->value . '%' : 'ZMW ' . number_format($coupon->value, 2) }}
                        </td>
                        <td class="px-6 py-4 text-gray-700">{{ $coupon->minimum_amount ? 'ZMW ' . number_format($coupon->minimum_amount, 2) : '--' }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $coupon->used_count }}{{ $coupon->usage_limit ? ' / ' . $coupon->usage_limit : '' }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $coupon->expires_at ? $coupon->expires_at->format('M d, Y') : 'Never' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $coupon->is_active && $coupon->is_valid ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $coupon->is_active && $coupon->is_valid ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('admin.coupons.edit', $coupon) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</a>
                                <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">No coupons found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($coupons, 'links'))
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $coupons->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    const typeSelect = document.querySelector('select[name="type"]');
    const statusSelect = document.querySelector('select[name="is_active"]');
    let debounceTimer;

    function filter() {
        const params = new URLSearchParams(window.location.search);
        if (searchInput.value) params.set('search', searchInput.value);
        else params.delete('search');
        if (typeSelect.value) params.set('type', typeSelect.value);
        else params.delete('type');
        if (statusSelect.value) params.set('is_active', statusSelect.value);
        else params.delete('is_active');
        params.delete('page');
        window.location.search = params.toString();
    }

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(filter, 400);
    });

    typeSelect.addEventListener('change', filter);
    statusSelect.addEventListener('change', filter);
});
</script>
@endpush
