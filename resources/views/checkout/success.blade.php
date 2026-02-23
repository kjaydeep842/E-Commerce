@extends('layouts.master')
@section('title', 'Order Placed!')

@section('content')
    <div class="max-w-lg mx-auto px-4 py-16 text-center">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-10">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-5 animate-bounce">
                <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 mb-2">Order Placed! 🎉</h1>
            <p class="text-slate-500 mb-1">Your order <strong class="text-violet-700">{{ $order->order_number }}</strong>
                has been placed successfully.</p>
            <p class="text-slate-400 text-sm mb-8">We'll send you a confirmation once it's processed.</p>

            <div class="bg-slate-50 rounded-xl p-4 text-left space-y-2 text-sm mb-8">
                <div class="flex justify-between"><span class="text-slate-500">Items</span><span
                        class="font-medium">{{ $order->items->count() }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Total</span><span
                        class="font-bold text-violet-700">₹{{ number_format($order->total, 0) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Payment</span>
                    <span
                        class="capitalize {{ $order->payment_method === 'cod' ? 'text-amber-600' : 'text-green-600' }} font-medium">
                        {{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Online Payment' }}
                    </span>
                </div>
            </div>

            <div class="flex flex-col gap-3">
                <a href="{{ route('orders.show', $order->id) }}"
                    class="py-3 bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-semibold rounded-xl hover:shadow-lg transition-all">
                    Track Order →
                </a>
                <a href="{{ route('products.index') }}"
                    class="py-3 border border-slate-200 text-slate-600 font-medium rounded-xl hover:border-violet-300 hover:text-violet-600 transition-all text-sm">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
@endsection