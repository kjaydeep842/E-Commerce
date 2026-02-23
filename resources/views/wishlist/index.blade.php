@extends('layouts.master')
@section('title', 'My Wishlist')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">My Wishlist</h1>
        @if($wishlist->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-100 p-16 text-center">
                <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
                <h3 class="font-semibold text-slate-700 text-xl mb-2">Your wishlist is empty</h3>
                <a href="{{ route('products.index') }}"
                    class="inline-flex mt-4 px-6 py-3 bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-semibold rounded-xl hover:shadow-md transition-all">Explore
                    Products</a>
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($wishlist as $item)
                    @include('products._card', ['product' => $item->product])
                @endforeach
            </div>
            <div class="mt-8">
                {{ $wishlist->links() }}
            </div>
        @endif
    </div>
@endsection