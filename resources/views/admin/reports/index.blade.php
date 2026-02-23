@extends('admin.layouts.app')
@section('title', 'Sales Reports')

@section('content')
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-bold text-slate-900">Sales Reports</h2>
        <a href="{{ route('admin.reports.export') }}?{{ http_build_query(request()->all()) }}"
            class="px-4 py-2 border border-violet-200 text-violet-700 text-sm font-semibold rounded-xl hover:bg-violet-50 transition-all">
            📄 Export PDF
        </a>
    </div>

    <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap gap-3 mb-5">
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-slate-600">From</label>
            <input type="date" name="from" value="{{ request('from') }}"
                class="px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
        </div>
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-slate-600">To</label>
            <input type="date" name="to" value="{{ request('to') }}"
                class="px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
        </div>
        <button type="submit"
            class="px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-xl hover:bg-slate-900 transition-colors">Generate</button>
    </form>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <div class="text-sm text-slate-500">Total Revenue</div>
            <div class="text-2xl font-extrabold text-violet-700">₹{{ number_format($totalRevenue, 0) }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <div class="text-sm text-slate-500">Total Orders</div>
            <div class="text-2xl font-extrabold text-slate-800">{{ $totalOrders }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Order #</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Customer</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Items</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Total</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-5 py-3 font-mono text-xs text-violet-600">{{ $order->order_number }}</td>
                            <td class="px-5 py-3 text-slate-700">{{ $order->user?->name }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $order->items->count() }}</td>
                            <td class="px-5 py-3 font-bold text-slate-800">₹{{ number_format($order->total, 0) }}</td>
                            <td class="px-5 py-3 text-slate-500 text-xs">{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-400">No paid orders in selected range.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection