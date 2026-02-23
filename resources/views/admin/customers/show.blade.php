@extends('admin.layouts.app')

@section('title', 'Customer Details - ' . $user->name)

@section('content')
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <nav class="flex mb-2 text-sm font-medium" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-slate-500">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="hover:text-violet-600 transition-colors">Dashboard</a></li>
                    <li class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <a href="{{ route('admin.customers.index') }}"
                            class="hover:text-violet-600 transition-colors">Customers</a>
                    </li>
                    <li class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span class="text-slate-900 font-bold">Details</span>
                    </li>
                </ol>
            </nav>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Customer Profile</h1>
        </div>

        <div class="flex items-center gap-3">
            <form action="{{ route('admin.customers.toggle', $user) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold transition-all shadow-sm
                            {{ $user->is_active ? 'bg-rose-50 text-rose-600 border border-rose-100 hover:bg-rose-600 hover:text-white' : 'bg-emerald-50 text-emerald-600 border border-emerald-100 hover:bg-emerald-600 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="{{ $user->is_active ? 'M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636' : 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' }}" />
                    </svg>
                    {{ $user->is_active ? 'Deactivate Customer' : 'Activate Customer' }}
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Customer Info Card -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-[2.5rem] border border-slate-100 p-8 shadow-sm">
                <div class="flex flex-col items-center text-center mb-8">
                    <div
                        class="w-24 h-24 bg-gradient-to-br from-violet-100 to-indigo-100 text-violet-700 rounded-full flex items-center justify-center text-4xl font-black mb-4 shadow-inner">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <h3 class="text-2xl font-black text-slate-900">{{ $user->name }}</h3>
                    <span
                        class="px-3 py-1 mt-2 text-xs font-bold rounded-full {{ $user->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                        {{ $user->is_active ? 'Active Account' : 'Suspended' }}
                    </span>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <div
                            class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-slate-400 group-hover:text-violet-600 shadow-sm border border-slate-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">
                                Email Address</p>
                            <p class="text-sm font-bold text-slate-700">{{ $user->email }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <div
                            class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-slate-400 shadow-sm border border-slate-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">
                                Customer Since</p>
                            <p class="text-sm font-bold text-slate-700">{{ $user->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <div
                            class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-slate-400 shadow-sm border border-slate-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">
                                Total Orders</p>
                            <p class="text-sm font-bold text-slate-700">{{ $user->orders()->count() }} Orders</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order History Card -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 leading-tight">Order History</h2>
                        <p class="text-slate-500 font-medium text-sm mt-1">Complete list of orders placed by this customer.
                        </p>
                    </div>
                    <div
                        class="w-12 h-12 rounded-2xl bg-white border border-slate-100 flex items-center justify-center text-violet-600 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>

                <div class="overflow-x-auto p-4">
                    <table class="w-full text-left">
                        <thead>
                            <tr
                                class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                                <th class="px-6 py-4">Order ID</th>
                                <th class="px-6 py-4">Date</th>
                                <th class="px-6 py-4">Total Amount</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($orders as $order)
                                <tr class="group hover:bg-slate-50/80 transition-all">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-2">
                                            <div class="w-2 h-2 rounded-full bg-violet-400"></div>
                                            <span
                                                class="font-mono font-bold text-slate-800 text-xs tracking-tight">#{{ $order->order_number }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-sm font-medium text-slate-600">
                                        {{ $order->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-5 text-sm font-black text-slate-900">
                                        ₹{{ number_format($order->total, 0) }}
                                    </td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="px-3 py-1 text-[10px] font-bold rounded-full uppercase
                                                            @php
                                                                $statusClasses = [
                                                                    'pending' => 'bg-amber-50 text-amber-700 border border-amber-100',
                                                                    'confirmed' => 'bg-blue-50 text-blue-700 border border-blue-100',
                                                                    'shipped' => 'bg-indigo-50 text-indigo-700 border border-indigo-100',
                                                                    'delivered' => 'bg-emerald-50 text-emerald-700 border border-emerald-100',
                                                                    'cancelled' => 'bg-rose-50 text-rose-700 border border-rose-100'
                                                                ];
                                                            @endphp
                                                            {{ $statusClasses[$order->status] ?? 'bg-slate-50 text-slate-700' }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                            class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl text-xs hover:bg-violet-600 hover:text-white hover:border-violet-600 transition-all shadow-sm">
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center">
                                            <div
                                                class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center text-slate-300 mb-4">
                                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                                </svg>
                                            </div>
                                            <h4 class="text-xl font-bold text-slate-900 mb-1">No Orders Found</h4>
                                            <p class="text-slate-400 font-medium text-sm">This customer hasn't placed any orders
                                                yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($orders->count() > 0)
                    <div class="p-8 border-t border-slate-100 bg-slate-50/30">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection