@extends('layouts.master')
@section('title', 'Home')

@section('content')
    {{-- ─── HERO SECTION ────────────────────────────────────────────── --}}
    <section class="relative bg-gradient-to-br from-violet-700 via-indigo-700 to-purple-800 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-10 left-10 w-72 h-72 bg-white rounded-full filter blur-3xl"></div>
            <div class="absolute bottom-10 right-10 w-96 h-96 bg-white rounded-full filter blur-3xl"></div>
        </div>
        <div
            class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28 flex flex-col md:flex-row items-center gap-10">
            <div class="flex-1 text-center md:text-left">
                <span class="inline-block bg-white/20 backdrop-blur-sm rounded-full px-4 py-1 text-sm font-medium mb-4">✨
                    New Arrivals Available</span>
                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6">
                    Shop the <span class="text-amber-300">Latest</span><br>Trends Online
                </h1>
                <p class="text-violet-200 text-lg mb-8 max-w-lg">Discover curated collections with fast delivery, easy
                    returns, and unbeatable prices.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                    <a href="{{ route('products.index') }}"
                        class="px-8 py-3 bg-white text-violet-700 font-semibold rounded-xl hover:bg-amber-300 hover:text-violet-900 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        Shop Now →
                    </a>
                    <a href="#categories"
                        class="px-8 py-3 bg-white/10 backdrop-blur-sm border border-white/30 text-white font-semibold rounded-xl hover:bg-white/20 transition-all">
                        Browse Categories
                    </a>
                </div>
            </div>
            <div class="flex-1 hidden md:flex justify-center">
                <div class="relative w-80 h-80">
                    <div class="absolute inset-0 bg-white/10 backdrop-blur-sm rounded-3xl transform rotate-6"></div>
                    <div
                        class="absolute inset-0 bg-gradient-to-br from-amber-400/30 to-rose-400/30 rounded-3xl transform -rotate-3">
                    </div>
                    <div class="relative h-full flex items-center justify-center rounded-3xl bg-white/10 backdrop-blur-sm">
                        <svg class="w-40 h-40 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        <!-- Stats bar -->
        <div class="relative border-t border-white/20 bg-white/5 backdrop-blur-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 grid grid-cols-3 gap-4 text-center">
                <div>
                    <div class="text-2xl font-bold text-amber-300">10K+</div>
                    <div class="text-xs text-violet-200">Products</div>
                </div>
                <div>
                    <div class="text-2xl font-bold text-amber-300">50K+</div>
                    <div class="text-xs text-violet-200">Happy Customers</div>
                </div>
                <div>
                    <div class="text-2xl font-bold text-amber-300">99%</div>
                    <div class="text-xs text-violet-200">Satisfaction</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ─── BRAND INTRO ────────────────────────────────────────────── --}}
    <section class="py-16 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="flex-1">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-violet-100 text-violet-700 text-xs font-bold uppercase tracking-wider mb-6">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-violet-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-violet-500"></span>
                        </span>
                        Who We Are
                    </div>
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900 mb-6 leading-tight">Elevating Your <span class="text-violet-600">Digital Shopping</span> Experience</h2>
                    <p class="text-slate-600 text-lg leading-relaxed mb-8">
                        At <strong class="text-slate-900">ShopLaravel</strong>, we don't just sell products; we deliver quality and trust. Every item in our collection is handpicked to ensure it meets our gold standard of excellence. From trend-setting fashion to cutting-edge electronics, we bring the best of the world directly to your doorstep.
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-violet-600 border border-slate-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Quality First</h4>
                                <p class="text-sm text-slate-500">Rigorous 5-point quality checks.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-violet-600 border border-slate-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Fast Shipping</h4>
                                <p class="text-sm text-slate-500">Orders shipped within 24 hours.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex-1 relative">
                    <div class="relative z-10 rounded-3xl overflow-hidden shadow-2xl border-8 border-white">
                        <div class="aspect-[4/3] bg-gradient-to-br from-violet-600 to-indigo-700 flex items-center justify-center">
                            <svg class="w-24 h-24 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div class="absolute inset-0 bg-violet-900/10"></div>
                    </div>
                    <!-- Decorative backdrops -->
                    <div class="absolute -top-10 -left-10 w-40 h-40 bg-violet-600/10 rounded-full blur-3xl"></div>
                    <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-indigo-600/10 rounded-full blur-3xl"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- ─── CATEGORIES ─────────────────────────────────────────────── --}}
    <section id="categories" class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                <div>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">Shop by <span class="text-violet-600">Category</span></h2>
                    <p class="text-slate-500 mt-1">Discover curated collections for every lifestyle.</p>
                </div>
                <a href="{{ route('products.index') }}" class="text-sm font-bold text-violet-600 hover:text-indigo-600 transition-colors uppercase tracking-widest flex items-center gap-2">
                    Explore All <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
                @forelse($categories as $category)
                    <a href="{{ route('categories.show', $category->slug) }}"
                        class="group flex flex-col items-center p-4 rounded-2xl bg-slate-50 hover:bg-gradient-to-br hover:from-violet-50 hover:to-indigo-50 border border-slate-100 hover:border-violet-200 transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                        <div
                            class="w-14 h-14 rounded-full bg-gradient-to-br from-violet-100 to-indigo-100 group-hover:from-violet-200 group-hover:to-indigo-200 flex items-center justify-center mb-3 transition-all">
                            @if($category->image)
                                <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}"
                                    class="w-10 h-10 object-cover rounded-full">
                            @else
                                <svg class="w-7 h-7 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            @endif
                        </div>
                        <span
                            class="text-sm font-semibold text-slate-700 group-hover:text-violet-700 text-center transition-colors">{{ $category->name }}</span>
                        <span class="text-xs text-slate-400 mt-0.5">{{ $category->products_count }} items</span>
                    </a>
                @empty
                    <div class="col-span-full text-center text-slate-400 py-8">No categories yet.</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ─── FEATURED PRODUCTS ──────────────────────────────────────── --}}
    @if($featuredProducts->isNotEmpty())
        <section class="py-16 bg-slate-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-10">
                    <div>
                        <h2 class="text-3xl font-bold text-slate-900">Featured Products</h2>
                        <p class="text-slate-500 mt-1">Handpicked for you</p>
                    </div>
                    <a href="{{ route('products.index') }}"
                        class="text-violet-600 hover:text-violet-700 font-semibold text-sm flex items-center gap-1">View All
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg></a>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($featuredProducts as $product)
                        @include('products._card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ─── NEW ARRIVALS ────────────────────────────────────────────── --}}
    @if($newArrivals->isNotEmpty())
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-10">
                    <div>
                        <h2 class="text-3xl font-bold text-slate-900">New Arrivals</h2>
                        <p class="text-slate-500 mt-1">Fresh from our collection</p>
                    </div>
                    <a href="{{ route('products.index') }}?sort=latest"
                        class="text-violet-600 hover:text-violet-700 font-semibold text-sm flex items-center gap-1">View All
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg></a>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($newArrivals as $product)
                        @include('products._card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ─── FEATURES BANNER ─────────────────────────────────────────── --}}
    <section class="py-12 bg-gradient-to-r from-violet-700 to-indigo-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            @foreach([
                    ['icon' => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4', 'title' => 'Free Shipping', 'desc' => 'On orders over ₹999'],
                    ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Secure Payment', 'desc' => '100% secure checkout'],
                    ['icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15', 'title' => 'Easy Returns', 'desc' => '30 day return policy'],
                    ['icon' => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z', 'title' => '24/7 Support', 'desc' => 'Always here for you'],
                ] as $feature)
                <div class="flex flex-col items-center gap-2">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $feature['icon'] }}"/></svg>
                    </div>
                    <div class="font-semibold">{{ $feature['title'] }}</div>
                    <div class="text-violet-200 text-sm">{{ $feature['desc'] }}</div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
