@extends('admin.layouts.app')
@section('title', 'Coupons')

@section('content')
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-bold text-slate-900">Coupons</h2>
        <a href="{{ route('admin.coupons.create') }}"
            class="px-4 py-2 bg-gradient-to-r from-violet-600 to-indigo-600 text-white text-sm font-semibold rounded-xl hover:shadow-md transition-all">+
            New Coupon</a>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Code</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Type</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Value</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Used</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Expires</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($coupons as $coupon)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-5 py-3 font-mono font-bold text-violet-700 tracking-wide text-xs">{{ $coupon->code }}</td>
                        <td class="px-5 py-3 capitalize text-slate-600">{{ $coupon->type }}</td>
                        <td class="px-5 py-3 font-semibold text-slate-800">
                            {{ $coupon->type === 'percentage' ? $coupon->value . '%' : '₹' . number_format($coupon->value, 0) }}
                        </td>
                        <td class="px-5 py-3 text-slate-600">
                            {{ $coupon->used_count }}{{ $coupon->max_uses ? ' / ' . $coupon->max_uses : '' }}</td>
                        <td class="px-5 py-3 text-slate-500 text-xs">{{ $coupon->expires_at?->format('d M Y') ?? 'Never' }}</td>
                        <td class="px-5 py-3"><span
                                class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $coupon->is_active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600' }}">{{ $coupon->is_active ? 'Active' : 'Inactive' }}</span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.coupons.edit', $coupon) }}"
                                    class="text-violet-600 hover:underline font-medium">Edit</a>
                                <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST"
                                    onsubmit="return confirm('Delete coupon?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-400 hover:text-red-600 hover:underline">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-slate-400">No coupons created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-slate-100">{{ $coupons->links() }}</div>
    </div>
@endsection