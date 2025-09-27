<div class="min-h-screen bg-gray-50 relative">

    <!-- Hero Section -->
    <div class="w-full bg-green-600 relative overflow-hidden py-16 sm:py-20 flex flex-col items-center justify-center text-center">
        <img src="{{ asset('images/store-banner.png') }}" alt="Convenience Store" class="absolute -top-10 left-1/2 transform -translate-x-1/2 w-3/4 opacity-15 sm:opacity-20">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white mb-4 drop-shadow-lg">Welcome to 5-Minutes Shop</h1>
        <p class="text-white text-sm sm:text-lg max-w-2xl drop-shadow-md px-4">
            Your one-stop convenience store for snacks, beverages, and daily essentials. Quick access, fresh quality, and unbeatable deals!
        </p>
        <a href="#products" class="mt-6 sm:mt-8 px-5 py-3 bg-white text-green-600 font-bold rounded-lg hover:bg-gray-100 transition">Shop Now</a>
    </div>

    <!-- Decorative Background Shapes -->
    <div class="absolute top-0 left-0 w-48 h-48 bg-green-200 rounded-full mix-blend-multiply opacity-20 animate-pulse"></div>
    <div class="absolute bottom-10 right-0 w-64 h-64 bg-green-300 rounded-full mix-blend-multiply opacity-15 animate-pulse"></div>

    <!-- Products Section -->
    <div id="products" class="py-16 px-4 sm:px-6 lg:px-8 flex flex-col items-center">

        <!-- Section Title -->
        <div class="text-center mb-12 max-w-2xl relative z-10">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Products</h2>
            <p class="text-gray-500 text-sm sm:text-base md:text-lg px-2 sm:px-0">
                Explore our convenience store products — snacks, beverages, and daily essentials. Quick access and fresh quality guaranteed!
            </p>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 max-w-7xl w-full relative z-10">
            @forelse($products as $product)
                <div class="group relative bg-white rounded-2xl shadow-md overflow-hidden cursor-pointer transform transition duration-500 hover:scale-105 hover:shadow-xl">

                    <!-- Product Image -->
                    <div class="relative w-full h-48 sm:h-56 md:h-60 bg-gray-100 overflow-hidden rounded-t-2xl">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default-product.png') }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover transition duration-500 group-hover:scale-110">

                        <!-- Discount Ribbon -->
                        @if($product->old_price)
                            <span class="absolute top-2 left-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded shadow-lg">
                                -{{ number_format((($product->old_price - $product->price) / $product->old_price) * 100, 0) }}%
                            </span>
                        @endif

                        <!-- Wishlist Icon -->
                        <button wire:click.prevent="toggleWishlist({{ $product->id }})"
                            class="absolute top-2 right-2 text-pink-500 hover:text-pink-600 transition text-xl">
                            <i class="fas fa-heart"></i>
                        </button>

                        <!-- Product Name Overlay -->
                        <h3 class="absolute bottom-2 left-2 text-white font-bold text-sm sm:text-base md:text-lg drop-shadow-md">{{ $product->name }}</h3>
                    </div>

                    <!-- Product Info -->
                    <div class="p-4 flex flex-col space-y-2">
                        <div class="flex items-center space-x-2">
                            <span class="text-green-600 font-bold text-base sm:text-lg">${{ number_format($product->price, 2) }}</span>
                            @if($product->old_price)
                                <span class="text-gray-400 line-through text-xs sm:text-sm">${{ number_format($product->old_price, 2) }}</span>
                            @endif
                        </div>

                        <div class="flex flex-col sm:flex-row justify-between mt-2 space-y-2 sm:space-y-0 sm:space-x-2">
                            <button wire:click.prevent="addToCart({{ $product->id }})"
                                class="flex-1 px-3 py-2 bg-green-500 text-white rounded-lg text-sm hover:bg-green-600 transition">
                                Add to Cart
                            </button>

                            <button wire:click.prevent="buyNow({{ $product->id }})"
                                class="flex-1 px-3 py-2 bg-blue-500 text-white rounded-lg text-sm hover:bg-blue-600 transition">
                                Buy Now
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-gray-500">No products found.</p>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="flex justify-center mt-10 w-full max-w-7xl relative z-10">
            {{ $products->links() }}
        </div>
    </div>
</div>
