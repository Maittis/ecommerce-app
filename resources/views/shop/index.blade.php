@extends('layouts.app')

@section('title', 'Shop Our Collection')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="flex mb-8 text-sm text-gray-500">
        <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900 font-medium">Shop</span>
    </nav>

    <h1 class="text-4xl font-bold text-gray-900 mb-8">Shop Our Collection</h1>

    <div x-data="{ catOpen: false }" class="lg:grid lg:grid-cols-4 lg:gap-x-8">
        <aside class="hidden lg:block">
            <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Categories</h3>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('shop.index') }}" class="text-sm {{ request('category') ? 'text-gray-500 hover:text-gray-700' : 'text-indigo-600 font-semibold' }}">
                        All Products
                    </a>
                </li>
                @foreach($categories as $cat)
                    <li>
                        <a href="{{ route('shop.index', array_merge(request()->except('category'), ['category' => $cat->slug])) }}"
                           class="text-sm {{ request('category') === $cat->slug ? 'text-indigo-600 font-semibold' : 'text-gray-500 hover:text-gray-700' }}">
                            {{ $cat->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </aside>

        <div class="lg:hidden mb-4">
            <button @click="catOpen = !catOpen" class="flex items-center justify-between w-full px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                <span>Categories</span>
                <svg class="w-4 h-4 transition-transform" :class="catOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="catOpen" @click.outside="catOpen = false" class="mt-2 bg-white border border-gray-200 rounded-lg p-4 space-y-2">
                <a href="{{ route('shop.index') }}" class="block text-sm {{ request('category') ? 'text-gray-500 hover:text-gray-700' : 'text-indigo-600 font-semibold' }}">All Products</a>
                @foreach($categories as $cat)
                    <a href="{{ route('shop.index', array_merge(request()->except('category'), ['category' => $cat->slug])) }}"
                       class="block text-sm {{ request('category') === $cat->slug ? 'text-indigo-600 font-semibold' : 'text-gray-500 hover:text-gray-700' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-3">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <form method="GET" action="{{ route('shop.index') }}" class="flex-1 max-w-md">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..."
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                </form>

                <div class="flex items-center gap-2">
                    <label for="sort" class="text-sm text-gray-500 whitespace-nowrap">Sort by:</label>
                    <select id="sort" onchange="window.location.href = this.value"
                            class="rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'name']) }}" {{ request('sort') === 'name' ? 'selected' : '' }}>Name</option>
                    </select>
                </div>
            </div>

            @if(request('search'))
                <p class="text-sm text-gray-500 mb-4">Showing results for "<span class="font-medium text-gray-900">{{ request('search') }}</span>"</p>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($products as $product)
                    <div class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        <a href="{{ route('shop.show', $product->slug) }}" class="block">
                            <div class="aspect-square bg-gradient-to-br from-indigo-100 via-purple-50 to-pink-100 relative overflow-hidden">
                                <img src="{{ $product->featured_image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" onerror="this.style.display='none'">
                                @if($product->compare_price && $product->compare_price > $product->price)
                                    <span class="absolute top-3 left-3 bg-rose-500 text-white text-xs font-bold px-2 py-1 rounded-lg">
                                        -{{ round((1 - $product->price / $product->compare_price) * 100) }}%
                                    </span>
                                @endif
                                @if($product->category)
                                    <span class="absolute top-3 right-3 bg-white/90 text-gray-700 text-xs font-medium px-2.5 py-1 rounded-full shadow-sm">
                                        {{ $product->category->name }}
                                    </span>
                                @endif
                            </div>
                        </a>

                        <div class="p-4">
                            @if($product->category)
                                <p class="text-xs text-indigo-600 font-medium uppercase tracking-wider mb-1">{{ $product->category->name }}</p>
                            @endif
                            <a href="{{ route('shop.show', $product->slug) }}">
                                <h3 class="text-sm font-semibold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $product->name }}</h3>
                            </a>

                            <div class="flex items-center gap-1 mt-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-3.5 h-3.5 {{ $i <= round($product->rating ?? 0) ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>

                            <div class="flex items-center gap-2 mt-2">
                                <span class="text-lg font-bold text-gray-900">ZMW {{ number_format($product->price, 2) }}</span>
                                @if($product->compare_price && $product->compare_price > $product->price)
                                    <span class="text-sm text-gray-400 line-through">ZMW {{ number_format($product->compare_price, 2) }}</span>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('cart.add') }}" class="mt-3">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-full bg-indigo-600 text-white text-sm font-medium py-2.5 rounded-lg hover:bg-indigo-700 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-16">
                        <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">No products found</h3>
                        <p class="mt-1 text-sm text-gray-500">Try adjusting your search or filter criteria.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $products->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
