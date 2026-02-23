@extends('admin.layouts.app')
@section('title', isset($category) ? 'Edit Category' : 'Create Category')

@section('content')
    <div class="max-w-2xl">
        <div class="flex items-center gap-3 mb-5">
            <a href="{{ route('admin.categories.index') }}" class="text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h2 class="text-xl font-bold text-slate-900">{{ isset($category) ? 'Edit Category' : 'Create Category' }}</h2>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <form
                action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
                method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @if(isset($category)) @method('PUT') @endif

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Name *</label>
                    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required
                        class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500 resize-none">{{ old('description', $category->description ?? '') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Parent Category</label>
                    <select name="parent_id"
                        class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                        <option value="">— None (top-level) —</option>
                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}" {{ (old('parent_id', $category->parent_id ?? '') == $parent->id) ? 'selected' : '' }}>{{ $parent->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Image</label>
                        <input type="file" name="image" accept="image/*"
                            class="w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100">
                        @if(isset($category) && $category->image)
                            <img src="{{ Storage::url($category->image) }}" class="mt-2 h-12 w-12 object-cover rounded-lg">
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                            min="0"
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                    </div>
                </div>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 accent-violet-600">
                    <span class="text-sm font-medium text-slate-700">Active</span>
                </label>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                        class="px-6 py-2.5 bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-semibold rounded-xl hover:shadow-md transition-all text-sm">
                        {{ isset($category) ? 'Update Category' : 'Create Category' }}
                    </button>
                    <a href="{{ route('admin.categories.index') }}"
                        class="px-6 py-2.5 border border-slate-200 text-slate-600 font-medium rounded-xl hover:border-slate-300 transition-all text-sm">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection