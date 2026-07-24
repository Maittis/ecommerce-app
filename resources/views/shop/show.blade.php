@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="flex mb-8 text-sm text-gray-500">
        <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ route('shop.index') }}" class="hover:text-indigo-600">Shop</a>
        @if($product->category)
            <span class="mx-2">/</span>
            <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-indigo-600">{{ $product->category->name }}</a>
        @endif
        <span class="mx-2">/</span>
        <span class="text-gray-900 font-medium">{{ $product->name }}</span>
    </nav>

    <div class="lg:grid lg:grid-cols-2 lg:gap-x-12">
        <div class="aspect-square bg-gradient-to-br from-indigo-100 via-purple-50 to-pink-100 rounded-2xl mb-8 lg:mb-0 overflow-hidden">
            <img src="{{ $product->featured_image }}" alt="{{ $product->name }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
        </div>

        <div>
            @if($product->category)
                <span class="inline-block text-xs text-indigo-600 font-medium uppercase tracking-wider mb-2">{{ $product->category->name }}</span>
            @endif

            <h1 class="text-3xl font-bold text-gray-900 mb-3">{{ $product->name }}</h1>

            <div class="flex items-center gap-3 mb-4">
                <div class="flex items-center gap-1">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= round($product->average_rating ?? 0) ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
                <span class="text-sm text-gray-500">({{ $product->review_count }} reviews)</span>
            </div>

            <div class="flex items-center gap-3 mb-6">
                <span class="text-3xl font-bold text-gray-900">ZMW {{ number_format($product->price, 2) }}</span>
                @if($product->compare_price && $product->compare_price > $product->price)
                    <span class="text-xl text-gray-400 line-through">ZMW {{ number_format($product->compare_price, 2) }}</span>
                    <span class="bg-rose-500 text-white text-xs font-bold px-2.5 py-1 rounded-lg">
                        -{{ round((1 - $product->price / $product->compare_price) * 100) }}%
                    </span>
                @endif
            </div>

            <p class="text-gray-600 mb-6 leading-relaxed">{{ $product->short_description ?? $product->description }}</p>

            <form method="POST" action="{{ route('cart.add') }}" class="mb-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="flex items-center gap-4 mb-4">
                    <div x-data="{ qty: 1 }" class="flex items-center border rounded-lg">
                        <button @click="qty = Math.max(1, qty - 1)" type="button" class="px-3 py-2 text-gray-600 hover:text-gray-900">-</button>
                        <input x-model="qty" type="number" name="quantity" value="1" min="1" class="w-16 text-center border-0 focus:ring-0" readonly>
                        <button @click="qty = Math.min(99, qty + 1)" type="button" class="px-3 py-2 text-gray-600 hover:text-gray-900">+</button>
                    </div>
                    <button type="submit" class="flex-1 bg-indigo-600 text-white font-medium py-3 px-6 rounded-lg hover:bg-indigo-700 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Add to Cart
                    </button>
                </div>
            </form>

            <div class="flex items-center gap-6 text-sm text-gray-500 mb-6">
                @if($product->stock_status === 'instock')
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                        In Stock
                    </span>
                @elseif($product->stock_status === 'onbackorder')
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 bg-amber-500 rounded-full"></span>
                        On Backorder
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 bg-rose-500 rounded-full"></span>
                        Out of Stock
                    </span>
                @endif
                @if($product->sku)
                    <span>SKU: <span class="text-gray-900 font-medium">{{ $product->sku }}</span></span>
                @endif
            </div>
        </div>
    </div>

    @if($product->description)
        <div class="mt-12 border-t border-gray-200 pt-10">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Description</h2>
            <div class="prose prose-gray max-w-none">
                {{ $product->description }}
            </div>
        </div>
    @endif

    <div class="mt-12 border-t border-gray-200 pt-10">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Reviews</h2>
        @forelse($product->reviews as $review)
            <div class="border-b border-gray-100 pb-6 mb-6 last:border-0 last:pb-0 last:mb-0">
                <div class="flex items-center justify-between mb-2">
                    <span class="font-medium text-gray-900">{{ $review->user->name ?? 'Anonymous' }}</span>
                    <span class="text-sm text-gray-400">{{ $review->created_at->format('M d, Y') }}</span>
                </div>
                <div class="flex items-center gap-1 mb-2">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
                <p class="text-gray-600 text-sm">{{ $review->comment }}</p>
            </div>
        @empty
            <div class="text-center py-10">
                <svg class="mx-auto h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <h3 class="mt-3 text-lg font-medium text-gray-900">No reviews yet</h3>
                <p class="mt-1 text-sm text-gray-500">Be the first to share your thoughts on this product.</p>
            </div>
        @endforelse
    </div>

    @if($relatedProducts->isNotEmpty())
        <div class="mt-12 border-t border-gray-200 pt-10">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Related Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    <div class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        <a href="{{ route('shop.show', $related->slug) }}" class="block">
                            <div class="aspect-square bg-gradient-to-br from-indigo-100 via-purple-50 to-pink-100 relative overflow-hidden">
                                <img src="{{ $related->featured_image }}" alt="{{ $related->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" onerror="this.style.display='none'">
                                @if($related->compare_price && $related->compare_price > $related->price)
                                    <span class="absolute top-3 left-3 bg-rose-500 text-white text-xs font-bold px-2 py-1 rounded-lg">
                                        -{{ round((1 - $related->price / $related->compare_price) * 100) }}%
                                    </span>
                                @endif
                                @if($related->category)
                                    <span class="absolute top-3 right-3 bg-white/90 text-gray-700 text-xs font-medium px-2.5 py-1 rounded-full shadow-sm">
                                        {{ $related->category->name }}
                                    </span>
                                @endif
                            </div>
                        </a>
                        <div class="p-4">
                            @if($related->category)
                                <p class="text-xs text-indigo-600 font-medium uppercase tracking-wider mb-1">{{ $related->category->name }}</p>
                            @endif
                            <a href="{{ route('shop.show', $related->slug) }}">
                                <h3 class="text-sm font-semibold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $related->name }}</h3>
                            </a>
                            <div class="flex items-center gap-1 mt-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-3.5 h-3.5 {{ $i <= round($related->average_rating ?? 0) ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="text-lg font-bold text-gray-900">ZMW {{ number_format($related->price, 2) }}</span>
                                @if($related->compare_price && $related->compare_price > $related->price)
                                    <span class="text-sm text-gray-400 line-through">ZMW {{ number_format($related->compare_price, 2) }}</span>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('cart.add') }}" class="mt-3">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $related->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-full bg-indigo-600 text-white text-sm font-medium py-2.5 rounded-lg hover:bg-indigo-700 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
