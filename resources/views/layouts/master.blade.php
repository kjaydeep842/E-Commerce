<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', \App\Models\Setting::get('site_name', config('app.name'))) — ShopLaravel</title>
    <meta name="description" content="@yield('meta_description', 'Premium online shopping experience')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex flex-col">

    {{-- ─── HEADER ─────────────────────────────────────────────────── --}}
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-2.5 group">
                    @if(\App\Models\Setting::get('site_logo'))
                        <img src="{{ Storage::url(\App\Models\Setting::get('site_logo')) }}" alt="Logo" class="h-10 w-auto object-contain">
                    @else
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-violet-600 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-violet-200 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                    @endif
                    <span class="text-2xl font-black tracking-tighter text-slate-900">
                        {{ \App\Models\Setting::get('site_name', 'SHOPLARAVEL') }}
                    </span>
                </a>

                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}"
                        class="text-slate-600 hover:text-violet-600 font-medium transition-colors">Home</a>
                    <a href="{{ route('products.index') }}"
                        class="text-slate-600 hover:text-violet-600 font-medium transition-colors">Shop</a>
                    @foreach(\App\Models\Category::where('is_active', true)->whereNull('parent_id')->take(4)->get() as $cat)
                        <a href="{{ route('categories.show', $cat->slug) }}"
                            class="text-slate-600 hover:text-violet-600 font-medium transition-colors">{{ $cat->name }}</a>
                    @endforeach
                </div>

                <!-- Right Icons -->
                <div class="flex items-center space-x-4">
                    <!-- Search -->
                    <a href="{{ route('products.index') }}"
                        class="text-slate-500 hover:text-violet-600 transition-colors hidden md:block">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </a>

                    <!-- Wishlist (auth only) -->
                    @auth
                        <a href="{{ route('wishlist.index') }}"
                            class="relative text-slate-500 hover:text-rose-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                            @php $wishlistCount = auth()->user()->wishlist()->count(); @endphp
                            <span id="wishlist-badge"
                                class="absolute -top-2 -right-2 bg-rose-500 text-white text-[10px] font-black w-4 h-4 flex items-center justify-center rounded-full {{ $wishlistCount > 0 ? '' : 'hidden' }}">
                                {{ $wishlistCount }}
                            </span>
                        </a>
                    @endauth
 
                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}"
                        class="relative text-slate-500 hover:text-violet-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        @php $cartCount = count(session()->get('cart', [])); @endphp
                        <span id="cart-badge"
                            class="absolute -top-2 -right-2 bg-violet-600 text-white text-[10px] font-black w-4 h-4 flex items-center justify-center rounded-full {{ $cartCount > 0 ? '' : 'hidden' }}">
                            {{ $cartCount }}
                        </span>
                    </a>

                    <!-- User Menu -->
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="flex items-center space-x-1 text-slate-600 hover:text-violet-600 font-medium transition-colors">
                                <div
                                    class="w-7 h-7 rounded-full bg-violet-100 text-violet-700 flex items-center justify-center text-sm font-bold">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" x-transition
                                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 py-2 z-50">
                                <a href="{{ route('orders.index') }}"
                                    class="block px-4 py-2 text-sm text-slate-700 hover:bg-violet-50 hover:text-violet-600">My
                                    Orders</a>
                                <a href="{{ route('wishlist.index') }}"
                                    class="block px-4 py-2 text-sm text-slate-700 hover:bg-violet-50 hover:text-violet-600">Wishlist</a>
                                <a href="{{ route('profile.edit') }}"
                                    class="block px-4 py-2 text-sm text-slate-700 hover:bg-violet-50 hover:text-violet-600">Profile</a>
                                @if(auth()->user()->isAdmin())
                                    <hr class="my-1 border-slate-100">
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="block px-4 py-2 text-sm text-violet-600 font-semibold hover:bg-violet-50">Admin
                                        Panel</a>
                                @endif
                                <hr class="my-1 border-slate-100">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button
                                        class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-red-50">Logout</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-sm font-medium text-slate-600 hover:text-violet-600 transition-colors">Login</a>
                        <a href="{{ route('register') }}"
                            class="text-sm font-medium bg-gradient-to-r from-violet-600 to-indigo-600 text-white px-4 py-2 rounded-lg hover:shadow-md transition-all">Register</a>
                    @endauth

                    <!-- Mobile menu -->
                    <button class="md:hidden text-slate-500" x-data x-on:click="$dispatch('toggle-menu')">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </nav>
        <!-- Mobile menu -->
        <div class="md:hidden border-t border-slate-100 bg-white" x-data="{ open: false }"
            @toggle-menu.window="open = !open" x-show="open" x-transition>
            <div class="px-4 py-3 space-y-2">
                <a href="{{ route('home') }}" class="block py-2 text-slate-600 font-medium">Home</a>
                <a href="{{ route('products.index') }}" class="block py-2 text-slate-600 font-medium">Shop</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="block py-2 text-slate-600 font-medium">My Orders</a>
                    <a href="{{ route('wishlist.index') }}" class="block py-2 text-slate-600 font-medium">Wishlist</a>
                @else
                    <a href="{{ route('login') }}" class="block py-2 text-slate-600 font-medium">Login</a>
                    <a href="{{ route('register') }}" class="block py-2 text-violet-600 font-semibold">Register</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- ─── FLASH & VALIDATION MESSAGES ────────────────────────────── --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 space-y-3">
        @if(session('success'))
            <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl"
                x-data x-init="setTimeout(() => $el.remove(), 4000)">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                <div class="flex items-center gap-2 font-bold mb-1 text-base">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Please fix the following issues:
                </div>
                <ul class="list-disc list-inside text-sm opacity-90">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- ─── MAIN CONTENT ────────────────────────────────────────────── --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- ─── FOOTER ──────────────────────────────────────────────────── --}}
    <footer class="bg-slate-900 text-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div
                            class="w-8 h-8 bg-gradient-to-br from-violet-500 to-indigo-500 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <span class="text-xl font-bold">ShopLaravel</span>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed">Premium shopping experience with fast delivery and
                        secure payments.</p>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About Us</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-4">Help</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="#" class="hover:text-white transition-colors">Shipping Policy</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Return & Refund</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Contact Us</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-4">Newsletter</h4>
                    <p class="text-slate-400 text-sm mb-3">Stay updated with latest offers.</p>
                    <div class="flex gap-2">
                        <input type="email" placeholder="Your email"
                            class="flex-1 px-3 py-2 bg-slate-800 border border-slate-700 rounded-lg text-sm text-white placeholder-slate-500 focus:outline-none focus:border-violet-500">
                        <button
                            class="px-4 py-2 bg-gradient-to-r from-violet-600 to-indigo-600 text-white rounded-lg text-sm hover:shadow-lg transition-all">→</button>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-800 mt-8 pt-6 text-center text-slate-500 text-sm">
                © {{ date('Y') }} ShopLaravel. All rights reserved. Built with Laravel & Tailwind CSS.
            </div>
        </div>
    </footer>

    @stack('scripts')
    <script>
        // Set CSRF token for all axios requests
        window.axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function toggleWishlist(productSlug, btn) {
            const icon = btn.querySelector('svg');
            const span = btn.querySelector('span');

            // Prevent multiple clicks
            if (btn.disabled) return;
            btn.disabled = true;
            btn.classList.add('opacity-50', 'scale-95');

            // Immediate feedback
            const toastId = showToast('Processing...', 'info');

            axios.post(`/wishlist/toggle/${productSlug}`)
                .then(response => {
                    const isAdded = response.data.added;
                    if (isAdded) {
                        icon.classList.remove('text-slate-400');
                        icon.classList.add('text-rose-500', 'fill-rose-500');
                        icon.setAttribute('fill', 'currentColor');
                        if (span) span.textContent = 'Remove from Wishlist';
                        updateToast(toastId, 'Added to wishlist', 'success');
                    } else {
                        icon.classList.remove('text-rose-500', 'fill-rose-500');
                        icon.classList.add('text-slate-400');
                        icon.setAttribute('fill', 'none');
                        if (span) span.textContent = 'Add to Wishlist';
                        updateToast(toastId, 'Removed from wishlist', 'info');
                    }

                    // Update header badge
                    if (response.data.wishlistCount !== undefined) {
                        updateBadge('wishlist-badge', response.data.wishlistCount);
                    }
                })
                .catch(error => {
                    if (error.response && error.response.status === 401) {
                        window.location.href = "{{ route('login') }}";
                    } else {
                        updateToast(toastId, 'Something went wrong', 'error');
                    }
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.classList.remove('opacity-50', 'scale-95');
                });
        }

        // Global Add to Cart
        function addToCart(productId, quantity = 1, btn = null) {
            if (btn) {
                btn.disabled = true;
                btn.classList.add('opacity-50', 'scale-95');
            }

            const toastId = showToast('Adding to cart...', 'info');

            axios.post(`/cart/add/${productId}`, { quantity: quantity })
                .then(response => {
                    if (response.data.success) {
                        updateToast(toastId, 'Added to cart!', 'success');
                        updateBadge('cart-badge', response.data.cartCount);
                    }
                })
                .catch(error => {
                    updateToast(toastId, 'Error adding to cart', 'error');
                })
                .finally(() => {
                    if (btn) {
                        btn.disabled = false;
                        btn.classList.remove('opacity-50', 'scale-95');
                    }
                });
        }

        function updateBadge(id, count) {
            const badge = document.getElementById(id);
            if (!badge) return;
            
            badge.textContent = count;
            if (count > 0) {
                badge.classList.remove('hidden');
                badge.classList.add('animate-bounce');
                setTimeout(() => badge.classList.remove('animate-bounce'), 1000);
            } else {
                badge.classList.add('hidden');
            }
        }

        function showToast(message, type = 'success') {
            const id = 'toast-' + Math.random().toString(36).substr(2, 9);
            const container = document.getElementById('toast-container') || createToastContainer();

            const toast = document.createElement('div');
            toast.id = id;
            toast.className = `transform transition-all duration-500 ease-out translate-y-10 opacity-0 flex items-center gap-3 px-6 py-4 rounded-2xl shadow-2xl border-2 bg-white min-w-[300px] pointer-events-auto mb-3`;

            updateToastContent(toast, message, type);
            container.appendChild(toast);

            requestAnimationFrame(() => {
                toast.classList.remove('translate-y-10', 'opacity-0');
            });

            setTimeout(() => {
                if (document.getElementById(id)) removeToast(id);
            }, 4000);

            return id;
        }

        function updateToast(id, message, type) {
            const toast = document.getElementById(id);
            if (!toast) return;
            toast.classList.add('scale-105');
            setTimeout(() => {
                updateToastContent(toast, message, type);
                toast.classList.remove('scale-105');
            }, 150);
        }

        function updateToastContent(toast, message, type) {
            const colors = {
                'success': 'border-emerald-100 text-emerald-800 shadow-emerald-100/50',
                'info': 'border-blue-100 text-blue-800 shadow-blue-100/50',
                'error': 'border-rose-100 text-rose-800 shadow-rose-100/50'
            };
            const iconColors = { 'success': 'bg-emerald-500', 'info': 'bg-blue-500', 'error': 'bg-rose-500' };

            toast.className = toast.className.replace(/border-\w+-\d+ text-\w+-\d+ shadow-\w+-\d+\/\d+/g, '');
            toast.classList.add(...colors[type].split(' '));

            toast.innerHTML = `
                <div class="flex-shrink-0 w-10 h-10 ${iconColors[type]} rounded-xl flex items-center justify-center shadow-inner">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        ${type === 'success' ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>' :
                    (type === 'info' ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>' :
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>')}
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="font-black text-sm uppercase tracking-tight">${type}</p>
                    <p class="text-slate-600 font-bold">${message}</p>
                </div>
            `;
        }

        function createToastContainer() {
            const container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'fixed bottom-6 right-6 z-[9999] flex flex-col items-end pointer-events-none';
            document.body.appendChild(container);
            return container;
        }

        function removeToast(id) {
            const toast = document.getElementById(id);
            if (!toast) return;
            toast.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => toast.remove(), 500);
        }
    </script>
</body>

</html>