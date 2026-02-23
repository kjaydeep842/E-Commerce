@extends('admin.layouts.app')
@section('title', 'Products')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <h2 class="text-xl font-bold text-slate-900">Products</h2>
        <a href="{{ route('admin.products.create') }}"
            class="px-4 py-2 bg-gradient-to-r from-violet-600 to-indigo-600 text-white text-sm font-semibold rounded-xl hover:shadow-md transition-all">+
            New Product</a>
    </div>

    <!-- Filters -->
    <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap gap-3 mb-5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or SKU..."
            class="flex-1 min-w-48 px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
        <select name="stock" onchange="this.form.submit()"
            class="px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
            <option value="">All Stock</option>
            <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Low Stock</option>
            <option value="out" {{ request('stock') === 'out' ? 'selected' : '' }}>Out of Stock</option>
        </select>
        <button type="submit"
            class="px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-xl hover:bg-slate-900 transition-colors">Search</button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Product</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase hidden sm:table-cell">
                            SKU</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Price</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Stock</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if($product->primaryImage)
                                        <img src="{{ Storage::url($product->primaryImage->image_path) }}"
                                            class="w-10 h-10 object-cover rounded-lg flex-shrink-0">
                                    @else
                                        <div
                                            class="w-10 h-10 bg-slate-100 rounded-lg flex-shrink-0 flex items-center justify-center text-slate-300">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-semibold text-slate-800 line-clamp-1">{{ $product->name }}</div>
                                        <div class="text-xs text-slate-400">{{ $product->category?->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 font-mono text-xs text-slate-500 hidden sm:table-cell">{{ $product->sku }}</td>
                            <td class="px-5 py-3">
                                @if($product->sale_price)
                                    <span class="font-bold text-violet-700">₹{{ number_format($product->sale_price, 0) }}</span>
                                    <span
                                        class="text-xs text-slate-400 line-through ml-1">₹{{ number_format($product->price, 0) }}</span>
                                @else
                                    <span class="font-semibold text-slate-800">₹{{ number_format($product->price, 0) }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <span
                                    class="font-semibold {{ $product->stock == 0 ? 'text-red-600' : ($product->isLowStock() ? 'text-amber-600' : 'text-green-600') }}">{{ $product->stock }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <span
                                    class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $product->is_active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600' }}">{{ $product->is_active ? 'Active' : 'Draft' }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                        class="text-violet-600 hover:underline font-medium">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                        onsubmit="return confirm('Delete this product?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-400 hover:text-red-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-400">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-slate-100">{{ $products->links() }}</div>
    </div>
@endsection