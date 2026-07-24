<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Store')) - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased text-gray-800 bg-gray-50">
    <div class="min-h-screen flex flex-col">
        @auth
            <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                @csrf
            </form>
        @endauth

        <div class="bg-gray-900 text-white text-xs text-center py-2 px-4">
            <span class="font-medium">Free shipping</span> on orders over $50 &middot;
            <span class="font-medium">30-day</span> easy returns
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="ml-4 text-indigo-300 hover:text-indigo-200 underline">Admin</a>
                @endif
            @endauth
        </div>

        <header x-data="{ mobileOpen: false }" class="bg-white border-b border-gray-200 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-gray-900">{{ config('app.name') }}</span>
                    </a>

                    <nav class="hidden lg:flex items-center space-x-8">
                        <a href="{{ route('home') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition">Home</a>
                        <a href="{{ route('shop.index') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition">Shop</a>
                        @php
                            $headerCategories = \App\Models\Category::active()->root()->ordered()->with('children')->get();
                        @endphp
                        @foreach($headerCategories->take(4) as $cat)
                            <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition">{{ $cat->name }}</a>
                        @endforeach
                    </nav>

                    <div class="flex items-center space-x-1 sm:space-x-4">
                        @auth
                            <a href="{{ route('account.wishlist.index') }}" class="relative p-1.5 sm:p-2 text-gray-600 hover:text-gray-900 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                @auth
                                    @if(auth()->user()->wishlist_count > 0)
                                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs w-4 h-4 flex items-center justify-center rounded-full">{{ auth()->user()->wishlist_count }}</span>
                                    @endif
                                @endauth
                            </a>
                        @endauth

                        <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-600 hover:text-gray-900 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"></path>
                            </svg>
                            @php $cartCount = collect(session('cart', []))->sum('quantity'); @endphp
                            @if($cartCount > 0)
                                <span class="absolute -top-1 -right-1 bg-indigo-600 text-white text-xs w-4 h-4 flex items-center justify-center rounded-full">{{ $cartCount }}</span>
                            @endif
                        </a>

                        @auth
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" class="flex items-center space-x-1 sm:space-x-2 text-sm font-medium text-gray-700 hover:text-gray-900 transition">
                                    <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                                    <div class="w-7 h-7 sm:w-8 sm:h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                                        <span class="text-xs font-bold text-indigo-600">{{ auth()->user()->initials }}</span>
                                    </div>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border py-1 z-50">
                                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Dashboard</a>
                                    <a href="{{ route('account.orders.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">My Orders</a>
                                    <a href="{{ route('account.wishlist.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Wishlist</a>
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Profile</a>
                                    @if(auth()->user()->is_admin)
                                        <div class="border-t"></div>
                                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-indigo-600 hover:bg-indigo-50 font-medium">Admin Panel</a>
                                    @endif
                                    <div class="border-t"></div>
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">Log Out</a>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="text-xs sm:text-sm font-medium text-gray-700 hover:text-indigo-600 transition whitespace-nowrap">Sign In</a>
                            <a href="{{ route('register') }}" class="text-xs sm:text-sm font-medium bg-indigo-600 text-white px-2.5 py-1.5 sm:px-4 sm:py-2 rounded-lg hover:bg-indigo-700 transition whitespace-nowrap">Get Started</a>
                        @endauth
                    </div>
                </div>
            </div>

            <div x-show="mobileOpen" class="lg:hidden border-t bg-white">
                <div class="px-4 py-3 space-y-2">
                    <a href="{{ route('home') }}" class="block py-2 text-sm font-medium text-gray-700 hover:text-indigo-600">Home</a>
                    <a href="{{ route('shop.index') }}" class="block py-2 text-sm font-medium text-gray-700 hover:text-indigo-600">Shop All</a>
                    @foreach($headerCategories as $cat)
                        <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="block py-2 text-sm font-medium text-gray-700 hover:text-indigo-600">{{ $cat->name }}</a>
                    @endforeach
                </div>
            </div>
        </header>

        <main class="flex-1">
            @if(session('success'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
                </div>
            @endif
            @if(session('error'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">{{ session('error') }}</div>
                </div>
            @endif
            @yield('content')
        </main>

        <footer class="bg-gray-900 text-gray-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <div class="flex items-center space-x-2 mb-4">
                            <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                            </div>
                            <span class="text-lg font-bold text-white">{{ config('app.name') }}</span>
                        </div>
                        <p class="text-sm text-gray-400">Your premium destination for quality products. Fast shipping, easy returns.</p>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Shop</h4>
                        <ul class="space-y-2">
                            <li><a href="{{ route('shop.index') }}" class="text-sm hover:text-white transition">All Products</a></li>
                            @foreach(\App\Models\Category::active()->root()->ordered()->take(4)->get() as $cat)
                                <li><a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="text-sm hover:text-white transition">{{ $cat->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Account</h4>
                        <ul class="space-y-2">
                            @auth
                                <li><a href="{{ route('account.orders.index') }}" class="text-sm hover:text-white transition">My Orders</a></li>
                                <li><a href="{{ route('account.wishlist.index') }}" class="text-sm hover:text-white transition">Wishlist</a></li>
                                <li><a href="{{ route('profile.edit') }}" class="text-sm hover:text-white transition">Profile</a></li>
                            @else
                                <li><a href="{{ route('login') }}" class="text-sm hover:text-white transition">Sign In</a></li>
                                <li><a href="{{ route('register') }}" class="text-sm hover:text-white transition">Register</a></li>
                            @endauth
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Support</h4>
                        <ul class="space-y-2">
                            <li><span class="text-sm">Contact Us</span></li>
                            <li><span class="text-sm">Shipping Info</span></li>
                            <li><span class="text-sm">Returns & Exchanges</span></li>
                            <li><span class="text-sm">FAQ</span></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-500">
                    &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                </div>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
