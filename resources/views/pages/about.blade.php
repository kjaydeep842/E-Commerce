@extends('layouts.master')

@section('title', 'About Us')

@section('content')
    <div class="bg-white">
        {{-- Hero Section --}}
        <div class="relative py-20 bg-slate-900 overflow-hidden">
            <div class="absolute inset-0 opacity-20">
                <div class="absolute inset-0 bg-gradient-to-br from-violet-600 to-indigo-900"></div>
                <div
                    class="absolute top-0 left-0 w-full h-full bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">
                </div>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center">
                <h1 class="text-4xl md:text-5xl font-black text-white mb-6 uppercase tracking-tighter">Our <span
                        class="text-violet-400">Story</span></h1>
                <p class="text-xl text-slate-300 max-w-3xl mx-auto leading-relaxed">Defining the future of online shopping
                    through quality, trust, and innovation.</p>
            </div>
        </div>

        {{-- Mission & Vision --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid md:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900 mb-6">Pioneering Excellence Since 2024</h2>
                    <div class="space-y-4 text-slate-600 text-lg leading-relaxed">
                        <p>Welcome to <strong>ShopLaravel</strong>, your premier destination for exceptional products and
                            unparalleled service. Our journey began with a simple mission: to bridge the gap between quality
                            manufacturing and the modern consumer.</p>
                        <p>We believe that every purchase should be an experience. That's why we meticulously curate our
                            catalog, ensuring that every item meets our rigorous standards for durability, design, and
                            value.</p>
                    </div>

                    <div class="mt-10 grid grid-cols-2 gap-6">
                        <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                            <div class="text-3xl font-bold text-violet-600 mb-1">10k+</div>
                            <div class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Happy Customers</div>
                        </div>
                        <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                            <div class="text-3xl font-bold text-violet-600 mb-1">24/7</div>
                            <div class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Expert Support</div>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div
                        class="aspect-square bg-gradient-to-tr from-violet-100 to-indigo-50 rounded-3xl overflow-hidden shadow-2xl relative group">
                        <div
                            class="absolute inset-0 bg-violet-600/10 group-hover:bg-violet-600/0 transition-colors duration-500">
                        </div>
                        <div class="absolute inset-x-0 bottom-0 p-8 bg-gradient-to-t from-slate-900/80 to-transparent">
                            <div class="text-white text-xl font-bold italic text-center">"Bringing the best of the world
                                directly to your doorstep."</div>
                        </div>
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-32 h-32 text-violet-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                    </div>
                    <!-- Decorative element -->
                    <div
                        class="absolute -top-6 -right-6 w-24 h-24 bg-violet-600 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse">
                    </div>
                </div>
            </div>
        </div>

        {{-- Why Choose Us --}}
        <div class="bg-slate-50 py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold text-slate-900">The ShopLaravel Edge</h2>
                    <div class="w-16 h-1 bg-violet-600 mx-auto mt-4 rounded-full"></div>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    @php
                        $features = [
                            ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Certified Quality', 'desc' => 'Every product goes through a multi-stage quality check before shipping.'],
                            ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Express Delivery', 'desc' => 'Our logistics network ensures your orders reach you in record time.'],
                            ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Secure Checkout', 'desc' => 'Bank-grade encryption ensures your data and transactions are always safe.']
                        ];
                    @endphp

                    @foreach($features as $f)
                        <div
                            class="bg-white p-8 rounded-3xl border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                            <div
                                class="w-12 h-12 bg-violet-100 rounded-2xl flex items-center justify-center text-violet-600 mb-6 group-hover:bg-violet-600 group-hover:text-white transition-colors duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="{{ $f['icon'] }}" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-3">{{ $f['title'] }}</h3>
                            <p class="text-slate-600 leading-relaxed">{{ $f['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection