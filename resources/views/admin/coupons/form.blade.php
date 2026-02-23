@extends('admin.layouts.app')
@section('title', isset($coupon) ? 'Edit Coupon' : 'Create Coupon')

@section('content')
    <div class="max-w-lg">
        <div class="flex items-center gap-3 mb-5">
            <a href="{{ route('admin.coupons.index') }}" class="text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h2 class="text-xl font-bold text-slate-900">{{ isset($coupon) ? 'Edit Coupon' : 'Create Coupon' }}</h2>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <form action="{{ isset($coupon) ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}"
                method="POST" class="space-y-4">
                @csrf @if(isset($coupon)) @method('PUT') @endif

                @if(!isset($coupon))
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Coupon Code *</label>
                        <input type="text" name="code" value="{{ old('code') }}" required placeholder="e.g. SAVE10"
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm uppercase focus:outline-none focus:ring-2 focus:ring-violet-500">
                        @error('code')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                @else
                    <div class="bg-slate-50 px-3 py-2.5 rounded-xl text-sm font-mono font-bold text-violet-700 tracking-wider">
                        {{ $coupon->code }}</div>
                @endif

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Type *</label>
                        <select name="type" required
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                            <option value="percentage" {{ old('type', $coupon->type ?? '') === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                            <option value="fixed" {{ old('type', $coupon->type ?? '') === 'fixed' ? 'selected' : '' }}>Fixed
                                Amount (₹)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Value *</label>
                        <input type="number" name="value" value="{{ old('value', $coupon->value ?? '') }}" required min="0"
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Min Order Amount</label>
                        <input type="number" name="min_order_amount"
                            value="{{ old('min_order_amount', $coupon->min_order_amount ?? '') }}" min="0" step="0.01"
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Max Discount (₹)</label>
                        <input type="number" name="max_discount"
                            value="{{ old('max_discount', $coupon->max_discount ?? '') }}" min="0" step="0.01"
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Max Uses</label>
                        <input type="number" name="max_uses" value="{{ old('max_uses', $coupon->max_uses ?? '') }}" min="1"
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500"
                            placeholder="Unlimited">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Expires At</label>
                        <input type="date" name="expires_at"
                            value="{{ old('expires_at', isset($coupon) ? $coupon->expires_at?->format('Y-m-d') : '') }}"
                            class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                    </div>
                </div>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $coupon->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 accent-violet-600">
                    <span class="text-sm font-medium text-slate-700">Active</span>
                </label>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                        class="px-6 py-2.5 bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-semibold rounded-xl text-sm hover:shadow-md transition-all">
                        {{ isset($coupon) ? 'Update Coupon' : 'Create Coupon' }}
                    </button>
                    <a href="{{ route('admin.coupons.index') }}"
                        class="px-6 py-2.5 border border-slate-200 text-slate-600 font-medium rounded-xl text-sm hover:border-slate-300 transition-all">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection