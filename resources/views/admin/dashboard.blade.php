@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
        @foreach([
                ['label' => 'Total Revenue', 'value' => '₹' . number_format($totalRevenue, 0), 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'from-violet-500 to-indigo-500'],
                ['label' => 'Total Orders', 'value' => $totalOrders, 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color' => 'from-blue-500 to-cyan-500'],
                ['label' => 'Customers', 'value' => $totalCustomers, 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0', 'color' => 'from-green-500 to-teal-500'],
                ['label' => 'Products', 'value' => $totalProducts, 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'color' => 'from-amber-500 to-orange-500'],
            ] as $stat)
            <div class="bg-white rounded-2xl border border-slate-100 p-5 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $stat['color'] }} flex items-center justify-center shadow-md flex-shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}"/></svg>
                </div>
                <div>
                    <div class="text-2xl font-extrabold text-slate-900">{{ $stat['value'] }}</div>
                    <div class="text-sm text-slate-500">{{ $stat['label'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                       <!-- Recent Orders -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="
                        font-bold text-slate-800">Recent Orders</h3>
                <a href=    "{{ route('admin.orders.index') }}" class="text-sm text-violet-600 hover:underline font-medium">View All</a>
            </div>
                <div class="    overflow-x-auto">
                <table c    lass="w-full text-sm">
                        <thea
                    d><tr class="text-xs text-slate-500 border-b border-slate-100">
                        <th class="pb-3 text-left font-semibold">Order #</th>
                        <th class="pb-3 text-left font-semibold">Customer</th>
                        <th class="pb-3 text-left font-semibold">Total</th>
                        <th class="pb-3 text-left font-semibold">Status</th>


                                                   </tr></thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($recentOrders as $order)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-3"><a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-violet-600 hover:underline text-xs">{{ $order->order_number }}</a></td>
                                <td class="py-3 text-slate-700">{{ $order->user->name }}</td>
                                <td class="py-3 font-semibold text-slate-800">₹{{ number_format($order->total, 0) }}</td>
                                <td class="py-3">
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full
                                        @php $c = ['pending' => 'bg-amber-50 text-amber-700', 'confirmed' => 'bg-blue-50 text-blue-700', 'delivered' => 'bg-green-50 text-green-700', 'cancelled' => 'bg-red-50 text-red-700']; @endphp
                                        {{ $c[$order->status] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Low Stock -->
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <h3 class="font-bold text-slate-800 mb-4">Low Stock Alert 🚨</h3>
            @if($lowStockProducts->isEmpty())
                <p class="text-sm text-slate-400 text-center py-8">A
                       ll products are well stocked.</p>
            @else

                                   <div class="space-y-3">
                    @foreach($lowStockProducts as $p)
                        <div class="flex items-center justify-between gap-3">
                            <a href="{{ route('admin.products.edit', $p) }}" class="text-sm text-slate-700 hover:text-violet-600 font-medium line-clamp-1 flex-1 transition-colors">{{ $p->name }}</a>
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $p->stock == 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }} flex-shrink-0">
                                {{ $p->stock }} left
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
