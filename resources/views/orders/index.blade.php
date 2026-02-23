@extends('layouts.master')
@section('title', 'My Orders')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">My Orders</h1>

        @if($orders->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-100 p-16 text-center">
                <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <h3 class="font-semibold text-slate-700 text-xl mb-2">No orders yet</h3>
                <a href="{{ route('products.index') }}"
                    class="inline-flex mt-4 px-6 py-3 bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-semibold rounded-xl hover:shadow-md transition-all">Shop
                    Now</a>
            </div>
        @else
            <div class="space-y-4">
                @foreach($orders as $order)
                    <div class="bg-white rounded-2xl border border-slate-100 p-5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                            <div>
                                <span class="font-bold text-slate-900 text-sm">{{ $order->order_number }}</span>
                                <span class="text-slate-400 text-xs ml-2">{{ $order->created_at->format('d M Y') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                                    @php
                                        $colors = ['pending' => 'bg-amber-50 text-amber-700', 'confirmed' => 'bg-blue-50 text-blue-700', 'processing' => 'bg-indigo-50 text-indigo-700', 'shipped' => 'bg-purple-50 text-purple-700', 'delivered' => 'bg-green-50 text-green-700', 'cancelled' => 'bg-red-50 text-red-700'];
                                    @endphp
                                    {{ $colors[$order->status] ?? 'bg-slate-50 text-slate-700' }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                                <span
                                    class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $order->payment_status === 'paid' ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 text-sm text-slate-500 mb-3">
                            <span>{{ $order->items->count() }} items</span>
                            <span>·</span>
                            <span class="font-bold text-slate-800">₹{{ number_format($order->total, 0) }}</span>
                        </div>
                        <div class="flex gap-3">
                            <a href="{{ route('orders.show', $order->id) }}"
                                class="text-sm font-medium text-violet-600 hover:text-violet-700 transition-colors">View Details
                                →</a>
                            <a href="{{ route('orders.invoice', $order->id) }}"
                                class="text-sm font-medium text-slate-500 hover:text-slate-700 transition-colors">📄 Invoice</a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection