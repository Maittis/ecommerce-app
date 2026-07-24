@extends('admin.layouts.app')
@section('title', 'Reviews')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="p-6 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex-1 flex flex-col sm:flex-row gap-4">
            <div class="relative flex-1 max-w-md">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by product or customer..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <select name="rating" class="border border-gray-300 rounded-lg text-sm px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">All Ratings</option>
                @foreach([5,4,3,2,1] as $r)
                    <option value="{{ $r }}" {{ request('rating') == $r ? 'selected' : '' }}>{{ $r }} Star{{ $r > 1 ? 's' : '' }}</option>
                @endforeach
            </select>
            <select name="status" class="border border-gray-300 rounded-lg text-sm px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">All Status</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            </select>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-6 py-3 font-medium text-gray-500">Product</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Customer</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Rating</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Comment</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Date</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Status</th>
                    <th class="px-6 py-3 font-medium text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($reviews as $review)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.products.edit', $review->product) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">{{ $review->product->name ?? 'Deleted' }}</a>
                        </td>
                        <td class="px-6 py-4 text-gray-700">{{ $review->user->name ?? 'Anonymous' }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-0.5">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-700 max-w-xs truncate">{{ $review->comment ?? '--' }}</td>
                        <td class="px-6 py-4 text-gray-700 whitespace-nowrap">{{ $review->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $review->is_approved ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $review->is_approved ? 'Approved' : 'Pending' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('admin.reviews.show', $review) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">View</a>
                                <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">No reviews found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($reviews, 'links'))
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $reviews->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    const ratingSelect = document.querySelector('select[name="rating"]');
    const statusSelect = document.querySelector('select[name="status"]');
    let debounceTimer;

    function filter() {
        const params = new URLSearchParams(window.location.search);
        if (searchInput.value) params.set('search', searchInput.value);
        else params.delete('search');
        if (ratingSelect.value) params.set('rating', ratingSelect.value);
        else params.delete('rating');
        if (statusSelect.value) params.set('status', statusSelect.value);
        else params.delete('status');
        params.delete('page');
        window.location.search = params.toString();
    }

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(filter, 400);
    });

    ratingSelect.addEventListener('change', filter);
    statusSelect.addEventListener('change', filter);
});
</script>
@endpush
