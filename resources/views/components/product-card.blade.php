@props(['product'])

<div class="bg-white rounded-lg shadow p-4 flex flex-col">
    <div class="h-32 bg-amber-100 rounded mb-3 flex items-center justify-center text-4xl overflow-hidden">
        @if($product->image)
            <img src="{{ asset('images/' . $product->image) }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-contain">
        @else
            🍞
        @endif
    </div>
    <a href="{{ route('catalog.show', $product) }}" class="font-semibold">{{ $product->name }}</a>

    <!-- Lógica de oferta en la tarjeta -->
    <div class="flex flex-col mt-1">
        @if($product->discount_price)
            <span class="text-xs text-gray-400 line-through">S/ {{ number_format($product->price, 2) }}</span>
            <span class="text-amber-700 font-bold text-lg">S/ {{ number_format($product->discount_price, 2) }}</span>
        @else
            <span class="text-amber-700 font-bold text-lg">S/ {{ number_format($product->price, 2) }}</span>
        @endif
    </div>

    <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-auto pt-3">
        @csrf
        <button class="w-full bg-amber-600 text-white rounded py-2 hover:bg-amber-700 transition">Agregar</button>
    </form>
</div>
