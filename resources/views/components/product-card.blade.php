@props(['product'])

<div class="bg-white rounded-lg shadow p-4 flex flex-col">
    <div class="h-32 bg-amber-100 rounded mb-3 flex items-center justify-center text-4xl">🍞</div>
    <a href="{{ route('catalog.show', $product) }}" class="font-semibold">{{ $product->name }}</a>
    <p class="text-amber-700 font-bold">S/ {{ number_format($product->price, 2) }}</p>
    <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-auto pt-3">
        @csrf
        <button class="w-full bg-amber-600 text-white rounded py-2">Agregar</button>
    </form>
</div>
