@extends('admin.layouts.app')
@section('title', isset($product) ? 'Edit Product' : 'Create Product')

@section('content')
    <div class="max-w-3xl">
        <div class="flex items-center gap-3 mb-5">
            <a href="{{ route('admin.products.index') }}" class="text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h2 class="text-xl font-bold text-slate-900">{{ isset($product) ? 'Edit Product' : 'Create Product' }}</h2>
        </div>

        <form action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}"
            method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if(isset($product)) @method('PUT') @endif

            <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-4">
                <h3 class="font-semibold text-slate-800 text-sm uppercase tracking-wide">Basic Info</h3>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
                        class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Description</label>
                    <textarea name="description" rows="4"
                        class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500 resize-none">{{ old('description', $product->description ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Short Description</label>
                    <textarea name="short_description" rows="2"
                        class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500 resize-none">{{ old('short_description', $product->short_description ?? '') }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Category *</label>
                        <select name="category_id" required
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                            <option value="">Select category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">SKU *</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" required
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-4">
                <h3 class="font-semibold text-slate-800 text-sm uppercase tracking-wide">Pricing & Inventory</h3>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Price (₹) *</label>
                        <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" step="0.01"
                            required
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Sale Price (₹)</label>
                        <input type="number" name="sale_price" value="{{ old('sale_price', $product->sale_price ?? '') }}"
                            step="0.01"
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Stock *</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" required
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Low Stock Threshold</label>
                        <input type="number" name="low_stock_threshold"
                            value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}" min="0"
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}"
                            min="0"
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                    </div>
                </div>
                <div class="flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 accent-violet-600">
                        <span class="text-sm font-medium text-slate-700">Active</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }} class="w-4 h-4 accent-violet-600">
                        <span class="text-sm font-medium text-slate-700">Featured</span>
                    </label>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-4">
                <h3 class="font-semibold text-slate-800 text-sm uppercase tracking-wide">Images</h3>
                <input type="file" name="images[]" multiple accept="image/*"
                    class="w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100">
                <p class="text-xs text-slate-400">First image = primary. You can select multiple images.</p>

                @if(isset($product) && $product->images->isNotEmpty())
                    <div class="flex flex-wrap gap-3 pt-2">
                        @foreach($product->images as $img)
                            <div class="relative group">
                                <img src="{{ Storage::url($img->image_path) }}" class="w-20 h-20 object-cover rounded-lg">
                                <form action="{{ route('admin.products.image.delete', $img) }}" method="POST"
                                    class="absolute inset-0 hidden group-hover:flex items-center justify-center bg-black/40 rounded-lg"
                                    onsubmit="return confirm('Delete image?')">
                                    @csrf @method('DELETE')
                                    <button
                                        class="w-8 h-8 bg-red-500 text-white rounded-full flex items-center justify-center text-sm hover:bg-red-600">✕</button>
                                </form>
                                @if($img->is_primary)
                                    <div
                                        class="absolute top-1 left-1 bg-violet-600 text-white text-[9px] font-bold px-1.5 py-0.5 rounded">
                                PRIMARY</div> @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="px-6 py-2.5 bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-semibold rounded-xl hover:shadow-md transition-all text-sm">
                    {{ isset($product) ? 'Update Product' : 'Create Product' }}
                </button>
                <a href="{{ route('admin.products.index') }}"
                    class="px-6 py-2.5 border border-slate-200 text-slate-600 font-medium rounded-xl hover:border-slate-300 transition-all text-sm">Cancel</a>
            </div>
        </form>
    </div>
@endsection