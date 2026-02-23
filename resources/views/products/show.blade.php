@extends('layouts.master')
@section('title', $product->name)

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-violet-600">Home</a>
            <span>/</span>
            <a href="{{ route('products.index') }}" class="hover:text-violet-600">Shop</a>
            <span>/</span>
            @if($product->category)
                <a href="{{ route('categories.show', $product->category->slug) }}"
                    class="hover:text-violet-600">{{ $product->category->name }}</a>
                <span>/</span>
            @endif
            <span class="text-slate-800 font-medium truncate">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-12">

            {{-- ─── PRODUCT IMAGES ──────────────────────────────────── --}}
            <div x-data="{ active: '{{ $product->images->first()?->image_path ?? '' }}' }">
                <div class="aspect-square rounded-2xl overflow-hidden bg-slate-50 border border-slate-100 mb-3">
                    @if($product->images->isNotEmpty())
                        <img :src="active ? '/storage/' + active : ''" alt="{{ $product->name }}"
                            class="w-full h-full object-contain">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-200">
                            <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif
                </div>
                @if($product->images->count() > 1)
                    <div class="flex gap-2 overflow-x-auto pb-1">
                        @foreach($product->images as $image)
                            <button @click="active = '{{ $image->image_path }}'"
                                :class="active === '{{ $image->image_path }}' ? 'ring-2 ring-violet-500' : 'ring-1 ring-slate-200'"
                                class="flex-shrink-0 w-16 h-16 rounded-lg overflow-hidden bg-slate-50 transition-all">
                                <img src="{{ Storage::url($image->image_path) }}" alt="thumb" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- ─── PRODUCT INFO ────────────────────────────────────── --}}
            <div>
                @if($product->category)
                    <a href="{{ route('categories.show', $product->category->slug) }}"
                        class="text-sm font-medium text-violet-500 hover:text-violet-700 mb-2 block">{{ $product->category->name }}</a>
                @endif
                <h1 class="text-2xl md:text-3xl font-bold text-slate-900 mb-3">{{ $product->name }}</h1>

                <!-- Rating & Reviews -->
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex items-center gap-1">
                        @php $avg = round($product->average_rating); @endphp
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= $avg ? 'text-amber-400 fill-amber-400' : 'text-slate-200 fill-slate-200' }}"
                                viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                    <span class="text-sm text-slate-500">({{ $product->reviews->count() }} reviews)</span>
                    @if($product->isLowStock())
                        <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">Only
                            {{ $product->stock }} left!</span>
                    @endif
                </div>

                <!-- Price -->
                <div class="flex items-baseline gap-3 mb-5">
                    @if($product->sale_price)
                        <span
                            class="text-3xl font-extrabold text-violet-700">₹{{ number_format($product->sale_price, 0) }}</span>
                        <span class="text-lg text-slate-400 line-through">₹{{ number_format($product->price, 0) }}</span>
                        @php $discount = round((($product->price - $product->sale_price) / $product->price) * 100); @endphp
                        <span class="text-sm font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded-full">{{ $discount }}%
                            OFF</span>
                    @else
                        <span class="text-3xl font-extrabold text-slate-900">₹{{ number_format($product->price, 0) }}</span>
                    @endif
                </div>

                <!-- Short Description -->
                @if($product->short_description)
                    <p class="text-slate-600 text-sm leading-relaxed mb-5 border-l-2 border-violet-200 pl-3">
                        {{ $product->short_description }}
                    </p>
                @endif

                <!-- Add to Cart -->
                @if($product->isOutOfStock())
                    <div class="bg-red-50 text-red-600 px-4 py-3 rounded-xl font-medium text-center mb-5">Out of Stock</div>
                @else
                    <div class="flex items-center gap-3 mb-5">
                        <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden">
                            <button type="button"
                                onclick="this.nextElementSibling.value = Math.max(1, +this.nextElementSibling.value - 1)"
                                class="px-4 py-3 text-slate-500 hover:bg-slate-50 font-bold transition-colors">−</button>
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                class="w-16 text-center py-3 text-sm font-semibold text-slate-800 focus:outline-none bg-white border-x border-slate-200">
                            <button type="button"
                                onclick="this.previousElementSibling.value = Math.min({{ $product->stock }}, +this.previousElementSibling.value + 1)"
                                class="px-4 py-3 text-slate-500 hover:bg-slate-50 font-bold transition-colors">+</button>
                        </div>
                        <button type="button"
                            onclick="addToCart({{ $product->id }}, this.closest('.flex').querySelector('input[name=quantity]').value, this)"
                            class="flex-1 py-3 bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-semibold rounded-xl hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                            🛒 Add to Cart
                        </button>
                    </div>
                @endif

                <!-- Wishlist Toggle -->
                @auth
                    <button id="wishlist-btn" onclick="toggleWishlist('{{ $product->slug }}', this)"
                        class="w-full py-2.5 border border-slate-200 rounded-xl text-sm font-medium text-slate-600 hover:border-rose-300 hover:text-rose-500 transition-all flex items-center justify-center gap-2 mb-5">
                        <svg class="w-4 h-4 {{ $isWishlisted ? 'fill-rose-500 text-rose-500' : '' }}"
                            fill="{{ $isWishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        <span>{{ $isWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist' }}</span>
                    </button>
                @endauth

                <!-- Meta -->
                <div class="text-xs text-slate-400 space-y-1 pt-4 border-t border-slate-100">
                    <div>SKU: <span class="font-mono text-slate-600">{{ $product->sku }}</span></div>
                    <div>Stock: <span class="font-medium text-slate-600">{{ $product->stock }} units</span></div>
                </div>
            </div>
        </div>

        {{-- ─── DESCRIPTION & REVIEWS TABS ──────────────────────────── --}}
        <div x-data="{ tab: 'desc' }" class="bg-white rounded-2xl border border-slate-100 overflow-hidden mb-12">
            <!-- Tab Nav -->
            <div class="flex border-b border-slate-100">
                <button @click="tab = 'desc'"
                    :class="tab === 'desc' ? 'border-b-2 border-violet-600 text-violet-600 bg-violet-50/50' : 'text-slate-500 hover:text-slate-800'"
                    class="px-6 py-4 text-sm font-semibold transition-all">Description</button>
                <button @click="tab = 'reviews'"
                    :class="tab === 'reviews' ? 'border-b-2 border-violet-600 text-violet-600 bg-violet-50/50' : 'text-slate-500 hover:text-slate-800'"
                    class="px-6 py-4 text-sm font-semibold transition-all">Reviews
                    ({{ $product->reviews->count() }})</button>
            </div>

            <!-- Description Tab -->
            <div x-show="tab === 'desc'" class="p-6">
                @if($product->description)
                    <div class="prose prose-slate max-w-none text-sm text-slate-600 leading-relaxed">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                @else
                    <p class="text-slate-400 text-sm">No description available.</p>
                @endif
            </div>

            <!-- Reviews Tab -->
            <div x-show="tab === 'reviews'" class="p-6">
                @if($product->reviews->isNotEmpty())
                    <div class="space-y-4 mb-8">
                        @foreach($product->reviews as $review)
                            <div class="border border-slate-100 rounded-xl p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <div class="flex items-center gap-2 mb-1">
                                            <div
                                                class="w-7 h-7 bg-violet-100 rounded-full flex items-center justify-center text-xs font-bold text-violet-700">
                                                {{ substr($review->user->name, 0, 1) }}
                                            </div>
                                            <span class="font-semibold text-sm text-slate-800">{{ $review->user->name }}</span>
                                        </div>
                                        <div class="flex gap-0.5 mb-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-amber-400 fill-amber-400' : 'text-slate-200 fill-slate-200' }}"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @endfor
                                        </div>
                                        @if($review->title)
                                        <p class="font-medium text-sm text-slate-800">{{ $review->title }}</p> @endif
                                        @if($review->comment)
                                        <p class="text-sm text-slate-600 mt-1">{{ $review->comment }}</p> @endif
                                    </div>
                                    <span
                                        class="text-xs text-slate-400 flex-shrink-0">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-slate-400 text-sm mb-6">No reviews yet. Be the first to review!</p>
                @endif

                <!-- Review Form -->
                @auth
                    <div class="border-t border-slate-100 pt-6">
                        <h4 class="font-semibold text-slate-800 mb-4">Write a Review</h4>
                        <form action="{{ route('reviews.store', $product) }}" method="POST" class="space-y-3">
                            @csrf
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-slate-700">Rating:</span>
                                <div class="flex gap-1" x-data="{ rating: 0 }">
                                    @for($i = 1; $i <= 5; $i++)
                                        <button type="button" @click="rating = {{ $i }}" class="text-2xl transition-all"
                                            :class="rating >= {{ $i }} ? 'text-amber-400' : 'text-slate-200'">★</button>
                                    @endfor
                                    <input type="hidden" name="rating" x-model="rating">
                                </div>
                            </div>
                            <input type="text" name="title" placeholder="Review title (optional)"
                                class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                            <textarea name="comment" rows="3" placeholder="Share your experience..."
                                class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500 resize-none"></textarea>
                            <button type="submit"
                                class="px-6 py-2 bg-violet-600 text-white font-semibold rounded-lg text-sm hover:bg-violet-700 transition-colors">Submit
                                Review</button>
                        </form>
                    </div>
                @else
                    <p class="text-sm text-slate-500 border-t border-slate-100 pt-4">
                        <a href="{{ route('login') }}" class="text-violet-600 font-semibold hover:underline">Login</a> to write
                        a review.
                    </p>
                @endauth
            </div>
        </div>

        {{-- ─── RELATED PRODUCTS ───────────────────────────────────── --}}
        @if($relatedProducts->isNotEmpty())
            <div>
                <h2 class="text-2xl font-bold text-slate-900 mb-6">Related Products</h2>
                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($relatedProducts as $rProduct)
                        @include('products._card', ['product' => $rProduct])
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection