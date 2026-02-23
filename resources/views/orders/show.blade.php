@extends('layouts.master')
@section('title', 'Order ' . $order->order_number)

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <a href="{{ route('orders.index') }}" class="text-sm text-slate-500 hover:text-violet-600 mb-1 block">← Back
                    to Orders</a>
                <h1 class="text-2xl font-bold text-slate-900">Order {{ $order->order_number }}</h1>
                <p class="text-sm text-slate-500">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>
            </div>
            <a href="{{ route('orders.invoice', $order->id) }}"
                class="px-4 py-2 border border-slate-200 text-slate-600 text-sm font-medium rounded-xl hover:border-violet-300 hover:text-violet-600 transition-all">
                📄 Download Invoice
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <!-- Left -->
            <div class="lg:col-span-2 space-y-5">

                <!-- Order Items -->
                <div class="bg-white rounded-2xl border border-slate-100 p-5">
                    <h3 class="font-bold text-slate-800 mb-4">Items</h3>
                    <div class="space-y-3">
                        @foreach($order->items as $item)
                            <div class="flex items-center gap-4">
                                @if($item->product?->primaryImage)
                                    <img src="{{ Storage::url($item->product->primaryImage->image_path) }}"
                                        class="w-14 h-14 object-cover rounded-lg flex-shrink-0">
                                @else
                                    <div
                                        class="w-14 h-14 bg-slate-100 rounded-lg flex-shrink-0 flex items-center justify-center text-slate-300">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <div class="font-medium text-sm text-slate-800">{{ $item->product_name }}</div>
                                    <div class="text-xs text-slate-500">₹{{ number_format($item->price, 0) }} ×
                                        {{ $item->quantity }}</div>
                                </div>
                                <div class="font-bold text-sm text-slate-800">₹{{ number_format($item->subtotal, 0) }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Tracking -->
                @if($order->tracking->isNotEmpty())
                    <div class="bg-white rounded-2xl border border-slate-100 p-5">
                        <h3 class="font-bold text-slate-800 mb-4">Tracking History</h3>
                        <div class="relative">
                            <div class="absolute left-3.5 top-0 bottom-0 w-px bg-slate-100"></div>
                            <div class="space-y-4">
                                @foreach($order->tracking->sortByDesc('created_at') as $track)
                                    <div class="flex gap-4 relative">
                                        <div
                                            class="w-7 h-7 rounded-full bg-violet-600 flex items-center justify-center flex-shrink-0 z-10">
                                            <div class="w-2.5 h-2.5 bg-white rounded-full"></div>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-sm text-slate-800">
                                                {{ ucfirst(str_replace('_', ' ', $track->status)) }}</div>
                                            @if($track->location)
                                            <div class="text-xs text-slate-500">📍 {{ $track->location }}</div> @endif
                                            @if($track->note)
                                            <div class="text-xs text-slate-400 mt-0.5">{{ $track->note }}</div> @endif
                                            <div class="text-xs text-slate-400 mt-0.5">
                                                {{ $track->created_at->format('d M Y, h:i A') }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Summary -->
            <div class="space-y-5">
                <div class="bg-white rounded-2xl border border-slate-100 p-5">
                    <h3 class="font-bold text-slate-800 mb-3">Summary</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal</span><span>₹{{ number_format($order->subtotal, 0) }}</span></div>
                        @if($order->discount > 0)
                            <div class="flex justify-between text-green-600"><span>Discount</span><span>−
                                    ₹{{ number_format($order->discount, 0) }}</span></div>
                        @endif
                        <div class="flex justify-between text-slate-600"><span>Shipping</span><span
                                class="text-green-600">FREE</span></div>
                        <div class="flex justify-between font-bold text-base border-t border-slate-100 pt-2">
                            <span>Total</span><span class="text-violet-700">₹{{ number_format($order->total, 0) }}</span>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 text-xs space-y-1.5 text-slate-500">
                        <div>Payment: <span
                                class="font-medium text-slate-700 capitalize">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                        </div>
                        <div>Payment Status: <span
                                class="font-medium {{ $order->payment_status === 'paid' ? 'text-green-600' : 'text-amber-600' }} capitalize">{{ $order->payment_status }}</span>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                @if($order->shippingAddress)
                    <div class="bg-white rounded-2xl border border-slate-100 p-5">
                        <h3 class="font-bold text-slate-800 mb-3">Delivery Address</h3>
                        <div class="text-sm text-slate-600 leading-relaxed">
                            <div class="font-semibold text-slate-800">{{ $order->shippingAddress->full_name }}</div>
                            <div>{{ $order->shippingAddress->phone }}</div>
                            <div>{{ $order->shippingAddress->full_address }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection