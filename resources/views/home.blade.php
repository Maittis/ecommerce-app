@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="relative bg-gradient-to-br from-indigo-900 via-purple-900 to-gray-900 text-white overflow-hidden">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMiIvPjwvZz48L2c+PC9zdmc+')] opacity-30"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
            <div class="max-w-3xl">
                <span class="inline-block bg-indigo-500 bg-opacity-30 text-indigo-200 text-xs font-semibold px-3 py-1 rounded-full mb-6">New Spring Collection</span>
                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6">Discover Premium Products</h1>
                <p class="text-lg md:text-xl text-gray-300 mb-8 max-w-2xl">Curated just for you. Explore our handpicked selection of premium products from top brands around the world.</p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('shop.index') }}" class="inline-flex items-center px-6 py-3 bg-white text-gray-900 font-semibold rounded-lg hover:bg-gray-100 transition shadow-lg">
                        Shop Now
                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                    <a href="#featured" class="inline-flex items-center px-6 py-3 border border-gray-400 text-gray-200 font-semibold rounded-lg hover:bg-white hover:bg-opacity-10 transition">
                        Explore Collection
                    </a>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-gray-50 to-transparent"></div>
    </section>

    <section id="featured" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Featured Products</h2>
                <p class="text-gray-500 mt-1">Handpicked favorites just for you</p>
            </div>
            <a href="{{ route('shop.index') }}" class="hidden sm:inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-700">
                View All
                <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($featuredProducts as $product)
                <div class="group bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg hover:border-gray-300 transition-all duration-200">
                    <a href="{{ route('shop.show', $product->slug) }}" class="block">
                        <div class="relative aspect-square bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center overflow-hidden">
                            @if($product->is_on_sale)
                                <span class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full z-10">-{{ $product->discount_percentage }}%</span>
                            @endif
                            <img src="{{ $product->featured_image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" onerror="this.style.display='none'">
                        </div>
                    </a>
                    <div class="p-4">
                        <span class="text-xs text-indigo-600 font-medium">{{ $product->category->name ?? 'Uncategorized' }}</span>
                        <a href="{{ route('shop.show', $product->slug) }}">
                            <h3 class="text-sm font-semibold text-gray-900 mt-1 group-hover:text-indigo-600 transition">{{ $product->name }}</h3>
                        </a>
                        @if($product->review_count > 0)
                        <div class="flex items-center space-x-1 mt-1">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-3.5 h-3.5 {{ $i <= round($product->average_rating) ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                            @endfor
                            <span class="text-xs text-gray-400 ml-1">({{ $product->review_count }})</span>
                        </div>
                        @endif
                        <div class="flex items-center space-x-2 mt-2">
                            @if($product->is_on_sale)
                                <span class="text-lg font-bold text-gray-900">{{ $product->formatted_price }}</span>
                                <span class="text-sm text-gray-400 line-through">{{ $product->formatted_compare_price }}</span>
                            @else
                                <span class="text-lg font-bold text-gray-900">{{ $product->formatted_price }}</span>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('cart.add') }}" class="mt-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-full bg-indigo-600 text-white text-sm font-medium py-2 rounded-lg hover:bg-indigo-700 transition flex items-center justify-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"></path>
                                </svg>
                                <span>Add to Cart</span>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500">No featured products available yet.</div>
            @endforelse
        </div>
    </section>

    <section class="bg-white border-t border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Shop by Category</h2>
                <p class="text-gray-500 mt-2">Find exactly what you need</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @forelse($categories as $cat)
                    <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="group relative bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl p-6 text-white overflow-hidden hover:shadow-xl transition-all duration-200 hover:-translate-y-1">
                        <div class="relative z-10">
                            <h3 class="text-lg font-bold">{{ $cat->name }}</h3>
                            <p class="text-sm text-white text-opacity-80 mt-1">{{ $cat->product_count }} Products</p>
                        </div>
                        <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-white bg-opacity-10 rounded-full"></div>
                        <div class="absolute -top-4 -left-4 w-16 h-16 bg-white bg-opacity-5 rounded-full"></div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-12 text-gray-500">No categories available.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Latest Products</h2>
                <p class="text-gray-500 mt-1">New arrivals you won't want to miss</p>
            </div>
            <a href="{{ route('shop.index') }}" class="hidden sm:inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-700">
                View All
                <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($latestProducts as $product)
                <div class="group bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg hover:border-gray-300 transition-all duration-200">
                    <a href="{{ route('shop.show', $product->slug) }}" class="block">
                        <div class="relative aspect-square bg-gradient-to-br from-purple-100 to-pink-100 flex items-center justify-center overflow-hidden">
                            @if($product->is_on_sale)
                                <span class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full z-10">-{{ $product->discount_percentage }}%</span>
                            @endif
                            <img src="{{ $product->featured_image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" onerror="this.style.display='none'">
                        </div>
                    </a>
                    <div class="p-4">
                        <span class="text-xs text-indigo-600 font-medium">{{ $product->category->name ?? 'Uncategorized' }}</span>
                        <a href="{{ route('shop.show', $product->slug) }}">
                            <h3 class="text-sm font-semibold text-gray-900 mt-1 group-hover:text-indigo-600 transition">{{ $product->name }}</h3>
                        </a>
                        <div class="flex items-center space-x-2 mt-2">
                            @if($product->is_on_sale)
                                <span class="text-lg font-bold text-gray-900">{{ $product->formatted_price }}</span>
                                <span class="text-sm text-gray-400 line-through">{{ $product->formatted_compare_price }}</span>
                            @else
                                <span class="text-lg font-bold text-gray-900">{{ $product->formatted_price }}</span>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('cart.add') }}" class="mt-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-full bg-indigo-600 text-white text-sm font-medium py-2 rounded-lg hover:bg-indigo-700 transition flex items-center justify-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"></path>
                                </svg>
                                <span>Add to Cart</span>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500">No products available yet.</div>
            @endforelse
        </div>
        <div class="mt-8 text-center">
            <a href="{{ route('shop.index') }}" class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">
                Browse All Products
                <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </section>
@endsection
