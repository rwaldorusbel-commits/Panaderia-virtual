@props(['product'])

<div class="bg-white rounded-xl shadow-sm p-4 flex flex-col h-full">

    {{-- Imagen con etiqueta de oferta --}}
    <div class="relative h-40 bg-amber-100 rounded-lg mb-3 flex items-center justify-center text-5xl overflow-hidden">
        @if($product->image)
            <img src="{{ asset('images/' . $product->image) }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-cover {{ $product->agotado ? 'grayscale' : '' }}">{{-- ADICIÓN 1: foto en gris si está agotado --}}
        @else
            🍞
        @endif
@if($product->discount_price)
    <span class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full shadow">
        OFERTA -{{ round((1 - $product->discount_price / $product->price) * 100) }}%
    </span>
@endif

        {{-- ADICIÓN 2: cartel AGOTADO sobre la foto --}}
        @if($product->agotado)
            <span class="absolute inset-0 bg-black/50 flex items-center justify-center text-white font-bold text-lg">
                AGOTADO
            </span>
        @endif
    </div>

    {{-- Nombre --}}
    <a href="{{ route('catalog.show', $product) }}" class="font-semibold text-stone-800 hover:text-amber-700">
        {{ $product->name }}
    </a>

    {{-- Precios --}}
    <div class="flex flex-col mt-1 min-h-[3rem] justify-end">
        @if($product->discount_price)
            <span class="text-xs text-gray-400 line-through">S/ {{ number_format($product->price, 2) }}</span>
            <span class="text-amber-700 font-bold text-lg">S/ {{ number_format($product->discount_price, 2) }}</span>
        @else
            <span class="text-amber-700 font-bold text-lg">S/ {{ number_format($product->price, 2) }}</span>
        @endif
    </div>

    {{-- Botón agregar --}}
    <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-auto pt-3">
        @csrf
        {{-- ADICIÓN 3: botón deshabilitado si no hay stock --}}
        @if($product->agotado)
            <button type="button" disabled class="w-full bg-stone-300 text-stone-500 rounded-lg py-2 cursor-not-allowed">Agotado</button>
        @else
            <button class="w-full bg-amber-600 text-white rounded-lg py-2 hover:bg-amber-700 transition">Agregar</button>
        @endif
    </form>
</div>
