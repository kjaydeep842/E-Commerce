<div
    class="group relative bg-white rounded-2xl overflow-hidden border border-slate-100 hover:border-violet-200 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
    <!-- Badges -->
    <div class="absolute top-3 left-3 z-10 flex flex-col gap-1.5">
        @if($product->is_featured)
            <span
                class="bg-amber-400 text-amber-950 text-[10px] font-black px-2 py-0.5 rounded-full shadow-sm uppercase tracking-wider">Featured</span>
        @endif
        @if($product->sale_price)
            <span
                class="bg-rose-500 text-white text-[10px] font-black px-2 py-0.5 rounded-full shadow-sm uppercase tracking-wider">Sale</span>
        @endif
    </div>

    <!-- Wishlist button -->
    @auth
        <button onclick="toggleWishlist('{{ $product->slug }}', this)" data-product-id="{{ $product->id }}"
            class="absolute top-3 right-3 z-10 w-9 h-9 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition-transform group/wish">
            <svg class="w-4 h-4 {{ auth()->user()->wishlistProducts->contains($product->id) ? 'text-rose-500 fill-rose-500' : 'text-slate-400' }}"
                fill="{{ auth()->user()->wishlistProducts->contains($product->id) ? 'currentColor' : 'none' }}"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
        </button>
    @endauth

    <!-- Product Image -->
    <a href="{{ route('products.show', $product->slug) }}" class="block aspect-square overflow-hidden bg-slate-50">
        @if($product->primaryImage)
            <img src="{{ Storage::url($product->primaryImage->image_path) }}" alt="{{ $product->name }}"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
            <div class="w-full h-full flex items-center justify-center text-slate-300">
                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        @endif
    </a>

    <!-- Info -->
    <div class="p-3">
        @if($product->category)
            <div class="text-xs text-violet-500 font-medium mb-1">{{ $product->category->name }}</div>
        @endif
        <a href="{{ route('products.show', $product->slug) }}"
            class="font-semibold text-slate-800 hover:text-violet-600 text-sm line-clamp-2 leading-snug transition-colors">{{ $product->name }}</a>

        <!-- Rating -->
        <div class="flex items-center gap-1 mt-1">
            @php $avg = round($product->average_rating); @endphp
            @for($i = 1; $i <= 5; $i++)
                <svg class="w-3 h-3 {{ $i <= $avg ? 'text-amber-400 fill-amber-400' : 'text-slate-200 fill-slate-200' }}"
                    viewBox="0 0 20 20" fill="currentColor">
                    <path
                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
            @endfor
        </div>

        <!-- Price -->
        <div class="flex items-center justify-between mt-2">
            <div>
                @if($product->sale_price)
                    <span class="font-bold text-violet-700">₹{{ number_format($product->sale_price, 0) }}</span>
                    <span class="text-xs text-slate-400 line-through ml-1">₹{{ number_format($product->price, 0) }}</span>
                @else
                    <span class="font-bold text-slate-800">₹{{ number_format($product->price, 0) }}</span>
                @endif
            </div>
            @if($product->isOutOfStock())
                <span class="text-[10px] font-bold uppercase tracking-wider text-red-500 bg-red-50 px-2 py-1 rounded-md">Out
                    of Stock</span>
            @else
                <button type="button" onclick="addToCart({{ $product->id }}, 1, this)"
                    class="w-8 h-8 bg-slate-900 text-white rounded-xl flex items-center justify-center hover:bg-violet-600 transition-all duration-300 hover:shadow-lg hover:shadow-violet-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </button>
            @endif
        </div>
    </div>
</div>