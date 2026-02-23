@extends('admin.layouts.app')
@section('title', 'Customers')

@section('content')
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-bold text-slate-900">Customers</h2>
    </div>
    <form action="{{ route('admin.customers.index') }}" method="GET" class="mb-5 flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or email..."
            class="flex-1 px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
        <button type="submit"
            class="px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-xl hover:bg-slate-900 transition-colors">Search</button>
    </form>
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Name</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Email</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Orders</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Joined</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($customers as $customer)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-5 py-3 font-semibold text-slate-800">{{ $customer->name }}</td>
                        <td class="px-5 py-3 text-slate-500">{{ $customer->email }}</td>
                        <td class="px-5 py-3 text-slate-700">{{ $customer->orders_count }}</td>
                        <td class="px-5 py-3 text-slate-500 text-xs">{{ $customer->created_at->format('d M Y') }}</td>
                        <td class="px-5 py-3"><span
                                class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $customer->is_active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600' }}">{{ $customer->is_active ? 'Active' : 'Inactive' }}</span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.customers.show', $customer) }}"
                                    class="text-violet-600 hover:underline font-medium text-xs">View</a>
                                <form action="{{ route('admin.customers.toggle', $customer) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button
                                        class="text-{{ $customer->is_active ? 'amber' : 'green' }}-500 hover:underline text-xs font-medium">{{ $customer->is_active ? 'Disable' : 'Enable' }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-slate-400">No customers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-slate-100">{{ $customers->links() }}</div>
    </div>
@endsection