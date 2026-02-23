@extends('layouts.master')
@section('title', 'Checkout')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Checkout</h1>

        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- ─── LEFT: ADDRESS & PAYMENT ─────────────────────── --}}
                <div class="lg:col-span-2 space-y-5">

                    <!-- Shipping Address -->
                    <div class="bg-white rounded-2xl border border-slate-100 p-5">
                        <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <span
                                class="w-6 h-6 bg-violet-600 text-white rounded-full flex items-center justify-center text-xs font-bold">1</span>
                            Shipping Address
                        </h3>

                        @if($addresses->isNotEmpty())
                            <div class="space-y-2 mb-4">
                                @foreach($addresses as $addr)
                                    <label
                                        class="flex items-start gap-3 p-3 border rounded-xl cursor-pointer hover:border-violet-300 transition-all has-[:checked]:border-violet-500 has-[:checked]:bg-violet-50 {{ $errors->has('address_id') ? 'border-red-200 bg-red-50/30' : 'border-slate-200' }}">
                                        <input type="radio" name="address_id" value="{{ $addr->id }}"
                                            class="mt-0.5 accent-violet-600" {{ $addr->is_default ? 'checked' : '' }}>
                                        <div class="text-sm">
                                            <div class="font-semibold text-slate-800">{{ $addr->full_name }} — {{ $addr->phone }}
                                            </div>
                                            <div class="text-slate-500">{{ $addr->full_address }}</div>
                                        </div>
                                    </label>
                                @endforeach
                                <label
                                    class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer hover:border-violet-300 transition-all has-[:checked]:border-violet-500 has-[:checked]:bg-violet-50 {{ $errors->has('address_id') ? 'border-red-200 bg-red-50/30' : 'border-slate-200' }}">
                                    <input type="radio" name="address_id" value="" class="accent-violet-600"
                                        id="new-addr-radio">
                                    <span class="text-sm font-medium text-slate-700">+ Add new address</span>
                                </label>
                            </div>
                            @error('address_id')
                                <p class="text-xs text-red-500 mb-4 font-medium">{{ $message }}</p>
                            @enderror
                        @endif

                        <!-- New Address Fields -->
                        <div id="new-addr-fields" class="{{ $addresses->isNotEmpty() ? 'hidden' : '' }} space-y-3">
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Full Name *</label>
                                    <input type="text" name="full_name" value="{{ old('full_name') }}"
                                        class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Phone *</label>
                                    <input type="text" name="phone" value="{{ old('phone') }}"
                                        class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Address Line 1 *</label>
                                <input type="text" name="address_line1" value="{{ old('address_line1') }}"
                                    class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500"
                                    placeholder="Street, Building, House no.">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Address Line 2</label>
                                <input type="text" name="address_line2" value="{{ old('address_line2') }}"
                                    class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500"
                                    placeholder="Area, Colony (optional)">
                            </div>
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">City *</label>
                                    <input type="text" name="city" value="{{ old('city') }}"
                                        class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">State *</label>
                                    <input type="text" name="state" value="{{ old('state') }}"
                                        class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Pincode *</label>
                                    <input type="text" name="pincode" value="{{ old('pincode') }}"
                                        class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white rounded-2xl border border-slate-100 p-5">
                        <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <span
                                class="w-6 h-6 bg-violet-600 text-white rounded-full flex items-center justify-center text-xs font-bold">2</span>
                            Payment Method
                        </h3>
                        <div class="space-y-2">
                            <label
                                class="flex items-center gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer has-[:checked]:border-violet-500 has-[:checked]:bg-violet-50 transition-all">
                                <input type="radio" name="payment_method" value="stripe" class="accent-violet-600">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-semibold text-slate-800">💳 Pay Online</span>
                                    <span class="text-xs text-slate-500">(Credit/Debit card via Stripe)</span>
                                </div>
                            </label>
                            <label
                                class="flex items-center gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer has-[:checked]:border-violet-500 has-[:checked]:bg-violet-50 transition-all">
                                <input type="radio" name="payment_method" value="cod" class="accent-violet-600" checked>
                                <div>
                                    <span class="text-sm font-semibold text-slate-800">💵 Cash on Delivery</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="bg-white rounded-2xl border border-slate-100 p-5">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Order Notes (optional)</label>
                        <textarea name="notes" rows="2"
                            class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500 resize-none"
                            placeholder="Any special instructions..."></textarea>
                    </div>
                </div>

                {{-- ─── RIGHT: ORDER SUMMARY ────────────────────────── --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl border border-slate-100 p-5 sticky top-24">
                        <h3 class="font-bold text-slate-800 mb-4">Order Summary</h3>
                        <div class="space-y-2 mb-4">
                            @foreach($cart as $item)
                                <div class="flex items-center justify-between gap-3 text-sm">
                                    <span class="text-slate-600 truncate flex-1">{{ $item['name'] }}
                                        ×{{ $item['quantity'] }}</span>
                                    <span
                                        class="font-medium text-slate-800 flex-shrink-0">₹{{ number_format($item['price'] * $item['quantity'], 0) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="space-y-2 text-sm border-t border-slate-100 pt-3 mb-3">
                            <div class="flex justify-between text-slate-600">
                                <span>Subtotal</span><span>₹{{ number_format($subtotal, 0) }}</span>
                            </div>
                            @if(session('coupon'))
                                <div class="flex justify-between text-green-600"><span>Discount
                                        ({{ session('coupon.code') }})</span><span>−
                                        ₹{{ number_format(session('coupon.discount'), 0) }}</span></div>
                            @endif
                            <div class="flex justify-between text-slate-600"><span>Shipping</span><span
                                    class="text-green-600 font-medium">FREE</span></div>
                        </div>
                        @php $finalTotal = $subtotal - (session('coupon.discount') ?? 0); @endphp
                        <div class="flex justify-between font-bold text-lg border-t border-slate-200 pt-3 mb-5">
                            <span>Total</span><span class="text-violet-700">₹{{ number_format($finalTotal, 0) }}</span>
                        </div>

                        <button type="submit"
                            class="w-full py-3 bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-semibold rounded-xl hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                            Place Order →
                        </button>
                        <p class="text-xs text-slate-400 text-center mt-3">🔒 Secure checkout — Your data is encrypted</p>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const radios = document.querySelectorAll('input[name="address_id"]');
                const newFields = document.getElementById('new-addr-fields');
                const newRadio = document.getElementById('new-addr-radio');

                if (newRadio) {
                    radios.forEach(r => {
                        r.addEventListener('change', () => {
                            newFields.classList.toggle('hidden', r !== newRadio || !r.checked);
                        });
                    });
                }
            });
        </script>
    @endpush
@endsection