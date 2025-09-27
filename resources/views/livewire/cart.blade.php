<div class="min-h-screen bg-gray-50 p-6">
    <h1 class="text-3xl font-bold mb-6">Your Cart</h1>

    @if(count($cartItems) > 0)
        <div class="grid gap-4">
            @foreach($cartItems as $index => $item)
                <div class="flex items-center justify-between p-4 bg-white rounded-lg shadow">
                    <div>
                        <h2 class="text-lg font-semibold">{{ $item['name'] ?? 'Item' }}</h2>
                        <p class="text-gray-500">Price: ${{ $item['price'] ?? 0 }}</p>
                        <p class="text-gray-500">Quantity: {{ $item['quantity'] ?? 1 }}</p>
                    </div>
                    <button wire:click="removeItem({{ $index }})" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                        Remove
                    </button>
                </div>
            @endforeach
        </div>

        <div class="mt-6 text-right">
            <p class="text-xl font-bold">
                Total: ${{ collect($cartItems)->sum(fn($i) => $i['price'] * $i['quantity']) }}
            </p>
            <button class="mt-2 px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">Checkout</button>
        </div>
    @else
        <p class="text-gray-500">Your cart is empty.</p>
    @endif
</div>
