@extends('admin.layouts.app')
@section('title', 'Review Details')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Review Details</h2>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                {{ $review->is_approved ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                {{ $review->is_approved ? 'Approved' : 'Pending' }}
            </span>
        </div>
        <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Product</p>
                    <p class="text-sm font-medium text-gray-900">{{ $review->product->name ?? 'Deleted' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Customer</p>
                    <p class="text-sm font-medium text-gray-900">{{ $review->user->name ?? 'Anonymous' }}</p>
                    @if($review->user)
                        <p class="text-xs text-gray-500">{{ $review->user->email }}</p>
                    @endif
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Rating</p>
                    <div class="flex items-center gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Date</p>
                    <p class="text-sm font-medium text-gray-900">{{ $review->created_at->format('F d, Y \a\t h:i A') }}</p>
                </div>
                @if($review->order)
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Order</p>
                    <p class="text-sm font-medium text-gray-900">
                        <a href="{{ route('admin.orders.show', $review->order) }}" class="text-indigo-600 hover:text-indigo-900">#{{ $review->order->order_number }}</a>
                    </p>
                </div>
                @endif
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Verified Purchase</p>
                    <p class="text-sm font-medium text-gray-900">{{ $review->is_verified_purchase ? 'Yes' : 'No' }}</p>
                </div>
            </div>

            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-1">Comment</p>
                <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-700 leading-relaxed">
                    {{ $review->comment ?? 'No comment provided.' }}
                </div>
            </div>

            @if($review->images)
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium mb-2">Images</p>
                    <div class="flex gap-2">
                        @foreach($review->images as $image)
                            <img src="{{ $image }}" alt="Review image" class="w-20 h-20 object-cover rounded-lg border">
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="flex items-center justify-between">
        <a href="{{ route('admin.reviews.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
            Back to Reviews
        </a>
        <div class="flex items-center space-x-3">
            @if(!$review->is_approved)
                <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition">Approve</button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.reviews.reject', $review) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-amber-600 rounded-lg hover:bg-amber-700 transition">Reject</button>
                </form>
            @endif
            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Delete this review?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 text-sm font-medium text-red-700 bg-white border border-red-300 rounded-lg hover:bg-red-50 transition">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
