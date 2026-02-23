@extends('admin.layouts.app')
@section('title', 'Categories')

@section('content')
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-bold text-slate-900">Categories</h2>
        <a href="{{ route('admin.categories.create') }}"
            class="px-4 py-2 bg-gradient-to-r from-violet-600 to-indigo-600 text-white text-sm font-semibold rounded-xl hover:shadow-md transition-all">+
            New Category</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Name</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Slug</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Parent</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($categories as $category)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                @if($category->image)
                                    <img src="{{ Storage::url($category->image) }}" class="w-8 h-8 rounded-lg object-cover">
                                @else
                                    <div
                                        class="w-8 h-8 rounded-lg bg-violet-100 flex items-center justify-center text-violet-400 text-xs font-bold">
                                        {{ substr($category->name, 0, 1) }}</div>
                                @endif
                                <span class="font-semibold text-slate-800">{{ $category->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-slate-500 font-mono text-xs">{{ $category->slug }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $category->parent?->name ?? '—' }}</td>
                        <td class="px-5 py-3"><span
                                class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $category->is_active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600' }}">{{ $category->is_active ? 'Active' : 'Inactive' }}</span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                    class="text-violet-600 hover:underline font-medium">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                    onsubmit="return confirm('Delete this category?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-400 hover:text-red-600 hover:underline">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center text-slate-400">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-slate-100">{{ $categories->links() }}</div>
    </div>
@endsection