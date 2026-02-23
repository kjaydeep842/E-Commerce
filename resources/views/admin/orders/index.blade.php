@extends('admin.layouts.app')
@section('title', 'Orders')

@section('content')
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-bold text-slate-900">Orders</h2>
    </div>

    <!-- Filters -->
    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap gap-3 mb-5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Order # or customer name"
            class="flex-1 min-w-48 px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
        <select name="status" onchange="this.form.submit()"
            class="px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
            <option value="">All Statuses</option>
            @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'returned'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit"
            class="px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-xl hover:bg-slate-900 transition-colors">Search</button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Order</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Customer</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Total</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Payment</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Date</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-5 py-3 font-mono text-xs text-violet-600">{{ $order->order_number }}</td>
                            <td class="px-5 py-3 text-slate-700 font-medium">{{ $order->user->name }}</td>
                            <td class="px-5 py-3 font-bold text-slate-800">₹{{ number_format($order->total, 0) }}</td>
                            <td class="px-5 py-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold
                                    @php $c = ['pending' => 'bg-amber-50 text-amber-700', 'confirmed' => 'bg-blue-50 text-blue-700', 'delivered' => 'bg-green-50 text-green-700', 'cancelled' => 'bg-red-50 text-red-700', 'shipped' => 'bg-purple-50 text-purple-700', 'processing' => 'bg-indigo-50 text-indigo-700']; @endphp
                                    {{ $c[$order->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td class="px-5 py-3"><span
                                    class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $order->payment_status === 'paid' ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700' }}">{{ ucfirst($order->payment_status) }}</span>
                            </td>
                            <td class="px-5 py-3 text-slate-500 text-xs">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                    class="text-violet-600 hover:underline font-medium">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-400">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-slate-100">{{ $orders->links() }}</div>
    </div>
@endsection