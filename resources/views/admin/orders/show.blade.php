@extends('admin.layouts.app')
@section('title', 'Order ' . $order->order_number)

@section('content')
    <div class="max-w-4xl">
        <div class="flex items-center gap-3 mb-5">
            <a href="{{ route('admin.orders.index') }}" class="text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h2 class="text-xl font-bold text-slate-900">Order {{ $order->order_number }}</h2>
            <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                @php $c = ['pending' => 'bg-amber-50 text-amber-700', 'delivered' => 'bg-green-50 text-green-700', 'cancelled' => 'bg-red-50 text-red-700', 'shipped' => 'bg-purple-50 text-purple-700']; @endphp
                {{ $c[$order->status] ?? 'bg-slate-100 text-slate-700' }}">
                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 space-y-5">
                <!-- Items -->
                <div class="bg-white rounded-2xl border border-slate-100 p-5">
                    <h3 class="font-bold text-slate-800 mb-4">Order Items</h3>
                    <div class="space-y-3">
                        @foreach($order->items as $item)
                            <div class="flex items-center gap-3">
                                @if($item->product?->primaryImage)
                                    <img src="{{ Storage::url($item->product->primaryImage->image_path) }}"
                                        class="w-12 h-12 object-cover rounded-lg flex-shrink-0">
                                @else
                                    <div
                                        class="w-12 h-12 bg-slate-100 rounded-lg flex-shrink-0 flex items-center justify-center text-slate-300 text-xs">
                                        N/A</div>
                                @endif
                                <div class="flex-1">
                                    <div class="font-medium text-sm text-slate-800">{{ $item->product_name }}</div>
                                    <div class="text-xs text-slate-500">₹{{ number_format($item->price, 0) }} ×
                                        {{ $item->quantity }}</div>
                                </div>
                                <div class="font-bold text-sm text-slate-800">₹{{ number_format($item->subtotal, 0) }}</div>
                            </div>
                        @endforeach
                        <div class="border-t border-slate-100 pt-3 mt-3 flex justify-between font-bold text-slate-800">
                            <span>Total</span><span class="text-violet-700">₹{{ number_format($order->total, 0) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Update Status -->
                <div class="bg-white rounded-2xl border border-slate-100 p-5">
                    <h3 class="font-bold text-slate-800 mb-4">Update Order Status</h3>
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="space-y-3">
                        @csrf @method('PATCH')
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">New Status</label>
                                <select name="status"
                                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                                    @foreach($trackingStages as $stage)
                                        <option value="{{ $stage }}" {{ $order->status === $stage ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $stage)) }}</option>
                                    @endforeach
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled
                                    </option>
                                    <option value="returned" {{ $order->status === 'returned' ? 'selected' : '' }}>Returned
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Payment Status</label>
                                <select name="payment_status"
                                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                                    <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                                </select>
                            </div>
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tracking Number</label>
                                <input type="text" name="tracking_number" placeholder="e.g. TRK123456"
                                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Location</label>
                            <input type="text" name="location" placeholder="e.g. Mumbai Hub"
                                class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Note</label>
                            <textarea name="note" rows="2"
                                class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500 resize-none"
                                placeholder="Optional note..."></textarea>
                        </div>
                        <button type="submit"
                            class="px-5 py-2 bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-semibold rounded-xl text-sm hover:shadow-md transition-all">
                            Update Status
                        </button>
                    </form>
                </div>

                <!-- Tracking History -->
                @if($order->tracking->isNotEmpty())
                    <div class="bg-white rounded-2xl border border-slate-100 p-5">
                        <h3 class="font-bold text-slate-800 mb-4">Tracking History</h3>
                        <div class="space-y-3">
                            @foreach($order->tracking->sortByDesc('created_at') as $track)
                                <div class="flex gap-3 text-sm">
                                    <div class="w-2 h-2 rounded-full bg-violet-500 mt-1.5 flex-shrink-0"></div>
                                    <div>
                                        <div class="font-semibold text-slate-800">
                                            {{ ucfirst(str_replace('_', ' ', $track->status)) }}</div>
                                        @if($track->location)
                                        <div class="text-xs text-slate-500">📍 {{ $track->location }}</div>@endif
                                        @if($track->note)
                                        <div class="text-xs text-slate-400">{{ $track->note }}</div>@endif
                                        <div class="text-xs text-slate-400">{{ $track->created_at->format('d M Y, h:i A') }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="space-y-5">
                <!-- Customer -->
                <div class="bg-white rounded-2xl border border-slate-100 p-5">
                    <h3 class="font-bold text-slate-800 mb-3">Customer</h3>
                    <div class="text-sm space-y-1">
                        <div class="font-semibold text-slate-800">{{ $order->user->name }}</div>
                        <div class="text-slate-500">{{ $order->user->email }}</div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.customers.show', $order->user) }}"
                            class="text-xs text-violet-600 hover:underline font-medium">View Profile →</a>
                    </div>
                </div>

                <!-- Summary -->
                <div class="bg-white rounded-2xl border border-slate-100 p-5">
                    <h3 class="font-bold text-slate-800 mb-3">Payment</h3>
                    <div class="text-sm space-y-1.5">
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal</span><span>₹{{ number_format($order->subtotal, 0) }}</span></div>
                        @if($order->discount > 0)
                            <div class="flex justify-between text-green-600">
                        <span>Discount</span><span>−₹{{ number_format($order->discount, 0) }}</span></div>@endif
                        <div class="flex justify-between font-bold text-slate-800 pt-1 border-t border-slate-100">
                            <span>Total</span><span class="text-violet-700">₹{{ number_format($order->total, 0) }}</span>
                        </div>
                        <div class="text-xs text-slate-500 pt-1">Method: <span
                                class="font-medium capitalize">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                        </div>
                        <div class="text-xs"><span
                                class="font-semibold {{ $order->payment_status === 'paid' ? 'text-green-600' : 'text-amber-600' }}">{{ ucfirst($order->payment_status) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Invoice -->
                <a href="{{ route('admin.orders.invoice', $order) }}"
                    class="block text-center py-2.5 border border-slate-200 text-slate-600 text-sm font-medium rounded-xl hover:border-violet-300 hover:text-violet-600 transition-all">
                    📄 Download Invoice
                </a>
            </div>
        </div>
    </div>
@endsection