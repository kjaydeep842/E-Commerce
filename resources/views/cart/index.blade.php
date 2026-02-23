@extends('layouts.master')
@section('title', 'Your Cart')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Shopping Cart
            <span class="text-base font-normal text-slate-400">({{ count($cart) }} items)</span>
        </h1>

        @if(empty($cart))
            <div class="bg-white rounded-2xl border border-slate-100 p-16 text-center">
                <svg class="w-20 h-20 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <h3 class="font-semibold text-slate-700 text-xl mb-2">Your cart is empty</h3>
                <p class="text-slate-400 mb-6">Looks like you haven't added anything yet.</p>
                <a href="{{ route('products.index') }}"
                    class="inline-flex px-6 py-3 bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-semibold rounded-xl hover:shadow-md transition-all">Start
                    Shopping</a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-3">
                    @foreach($cart as $id => $item)
                        <div class="bg-white rounded-xl border border-slate-100 p-4 flex items-center gap-4">
                            <!-- Image -->
                            <a href="{{ route('products.show', $item['slug']) }}" class="flex-shrink-0">
                                @if($item['image'])
                                    <img src="{{ Storage::url($item['image']) }}" alt="{{ $item['name'] }}"
                                        class="w-16 h-16 object-cover rounded-lg">
                                @else
                                    <div class="w-16 h-16 bg-slate-100 rounded-lg flex items-center justify-center text-slate-300">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            </a>

                            <!-- Info -->
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('products.show', $item['slug']) }}"
                                    class="font-semibold text-slate-800 hover:text-violet-600 text-sm line-clamp-2 transition-colors">{{ $item['name'] }}</a>
                                <p class="text-violet-700 font-bold text-sm mt-0.5">₹{{ number_format($item['price'], 0) }}</p>
                            </div>

                            <!-- Qty & Remove -->
                            <div class="flex items-center gap-3 flex-shrink-0">
                                <form action="{{ route('cart.update', $id) }}" method="POST"
                                    class="flex items-center border border-slate-200 rounded-lg overflow-hidden">
                                    @csrf @method('PATCH')
                                    <button type="submit" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}"
                                        class="px-3 py-1.5 text-slate-500 hover:bg-slate-50 text-sm font-bold">−</button>
                                    <span
                                        class="px-3 py-1.5 text-sm font-semibold text-slate-800 bg-white border-x border-slate-200">{{ $item['quantity'] }}</span>
                                    <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}"
                                        class="px-3 py-1.5 text-slate-500 hover:bg-slate-50 text-sm font-bold">+</button>
                                </form>
                                <div class="text-sm font-bold text-slate-800 w-20 text-right">
                                    ₹{{ number_format($item['price'] * $item['quantity'], 0) }}</div>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="text-slate-300 hover:text-red-500 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach

                    <!-- Clear Cart -->
                    <form action="{{ route('cart.clear') }}" method="POST" class="text-right">
                        @csrf @method('DELETE')
                        <button class="text-sm text-slate-400 hover:text-red-500 transition-colors">🗑 Clear all items</button>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl border border-slate-100 p-5 sticky top-24">
                        <h3 class="font-bold text-slate-800 mb-4">Order Summary</h3>

                        <!-- Coupon -->
                        @if(session('coupon'))
                            <div
                                class="bg-green-50 border border-green-200 rounded-xl p-3 flex items-center justify-between mb-4 text-sm">
                                <span class="text-green-700 font-medium">🎉 {{ session('coupon.code') }} applied!</span>
                                <form action="{{ route('checkout.coupon.remove') }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="text-red-400 hover:text-red-600">✕</button>
                                </form>
                            </div>
                        @else
                            <form action="{{ route('checkout.coupon.apply') }}" method="POST" class="flex gap-2 mb-4">
                                @csrf
                                <input type="text" name="coupon_code" placeholder="Coupon code"
                                    class="flex-1 px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500 uppercase">
                                <button type="submit"
                                    class="px-3 py-2 bg-violet-100 text-violet-700 font-semibold rounded-lg text-sm hover:bg-violet-200 transition-colors">Apply</button>
                            </form>
                        @endif

                        <div class="space-y-2 text-sm border-t border-slate-100 pt-3 mb-3">
                            <div class="flex justify-between text-slate-600"><span>Subtotal</span><span
                                    class="font-medium">₹{{ number_format($total, 0) }}</span></div>
                            @if(session('coupon'))
                                <div class="flex justify-between text-green-600"><span>Discount</span><span class="font-medium">−
                                        ₹{{ number_format(session('coupon.discount'), 0) }}</span></div>
                            @endif
                            <div class="flex justify-between text-slate-600"><span>Shipping</span><span
                                    class="font-medium text-green-600">FREE</span></div>
                        </div>
                        <div class="flex justify-between font-bold text-lg border-t border-slate-200 pt-3 mb-5">
                            <span>Total</span>
                            <span
                                class="text-violet-700">₹{{ number_format($total - (session('coupon.discount') ?? 0), 0) }}</span>
                        </div>

                        @auth
                            <a href="{{ route('checkout.index') }}"
                                class="block w-full text-center py-3 bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-semibold rounded-xl hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                                Proceed to Checkout →
                            </a>
                        @else
                            <a href="{{ route('login') }}?redirect={{ urlencode(route('checkout.index')) }}"
                                class="block w-full text-center py-3 bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-semibold rounded-xl hover:shadow-lg transition-all">
                                Login to Checkout
                            </a>
                        @endauth

                        <a href="{{ route('products.index') }}"
                            class="block text-center mt-3 text-sm text-slate-500 hover:text-violet-600 transition-colors">←
                            Continue Shopping</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection