@extends('layouts.master')
@section('title', 'Shop All Products')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col lg:flex-row gap-8">

        {{-- ─── SIDEBAR FILTERS ─────────────────────────────────── --}}
        <aside class="w-full lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-2xl border border-slate-100 p-5 sticky top-24">
                <h3 class="font-bold text-slate-800 mb-4 text-lg">Filters</h3>
                <form action="{{ route('products.index') }}" method="GET" id="filter-form">

                    <!-- Search -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Search products..."
                               class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                    </div>

                    <!-- Categories -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Category</label>
                        <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                            @foreach($categories as $cat)
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="category" value="{{ $cat->slug }}"
                                       {{ request('category') == $cat->slug ? 'checked' : '' }}
                                       class="accent-violet-600" onchange="document.getElementById('filter-form').submit()">
                                <span class="text-sm text-slate-600 group-hover:text-violet-600 transition-colors">{{ $cat->name }}</span>
                                <span class="ml-auto text-xs text-slate-400">({{ $cat->products_count }})</span>
                            </label>
                            @endforeach
                        </div>
                        @if(request('category'))
                            <a href="{{ route('products.index', array_merge(request()->except('category'))) }}" class="text-xs text-violet-500 hover:underline mt-1 block">✕ Clear category</a>
                        @endif
                    </div>

                    <!-- Price Range -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Price Range</label>
                        <div class="flex gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min"
                                   class="w-1/2 px-2 py-1.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max"
                                   class="w-1/2 px-2 py-1.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                        </div>
                    </div>

                    <!-- Sort -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Sort By</label>
                        <select name="sort" onchange="this.form.submit()"
                                class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                            <option value="latest" {{ request('sort','latest')=='latest' ? 'selected' : '' }}>Latest First</option>
                            <option value="price_asc" {{ request('sort')=='price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ request('sort')=='price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="name" {{ request('sort')=='name' ? 'selected' : '' }}>Name A-Z</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-2 bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-semibold rounded-xl hover:shadow-md transition-all text-sm">
                        Apply Filters
                    </button>
                    @if(request()->hasAny(['search','category','min_price','max_price','sort']))
                        <a href="{{ route('products.index') }}" class="block text-center mt-2 text-sm text-slate-500 hover:text-violet-600 transition-colors">Clear All</a>
                    @endif
                </form>
            </div>
        </aside>

        {{-- ─── PRODUCTS GRID ──────────────────────────────────── --}}
        <div class="flex-1">
            <!-- Header -->
            <div class="flex items-center justify-between mb-5">
                <p class="text-slate-500 text-sm">
                    Showing <strong class="text-slate-800">{{ $products->firstItem() ?? 0 }}</strong>–<strong class="text-slate-800">{{ $products->lastItem() ?? 0 }}</strong>
                    of <strong class="text-slate-800">{{ $products->total() }}</strong> products
                    @if(isset($category)) in <strong class="text-violet-600">{{ $category->name }}</strong> @endif
                </p>
            </div>

            @if($products->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-100 p-16 text-center">
                <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h3 class="font-semibold text-slate-700 text-lg">No products found</h3>
                <p class="text-slate-400 text-sm mt-1">Try adjusting your filters or <a href="{{ route('products.index') }}" class="text-violet-600 hover:underline">clear all filters</a></p>
            </div>
            @else
            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($products as $product)
                    @include('products._card', ['product' => $product])
                @endforeach
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
            <div class="mt-8">{{ $products->links() }}</div>
            @endif
            @endif
        </div>
    </div>
</div>
@endsection
