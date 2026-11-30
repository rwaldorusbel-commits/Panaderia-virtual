@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 grid md:grid-cols-2 gap-6">
        <div class="h-64 bg-amber-100 rounded flex items-center justify-center text-7xl">🍞</div>
        <div>
            <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
            <p class="text-stone-500 mb-2">{{ $product->category->name }}</p>
            <p class="mb-4">{{ $product->description }}</p>

            <!-- Precio con lógica de oferta -->
            <div class="mb-4 flex items-center gap-3">
                @if($product->discount_price)
                    <span class="text-2xl text-amber-700 font-bold">S/ {{ number_format($product->discount_price, 2) }}</span>
                    <span class="text-lg text-gray-400 line-through">S/ {{ number_format($product->price, 2) }}</span>
                    <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">¡OFERTA!</span>
                @else
                    <span class="text-2xl text-amber-700 font-bold">S/ {{ number_format($product->price, 2) }}</span>
                @endif
            </div>

            <form method="POST" action="{{ route('cart.add', $product) }}" class="flex gap-2">
                @csrf
                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="border rounded w-20 p-2">
                <button class="bg-amber-600 text-white rounded px-6">Agregar al carrito</button>
            </form>
        </div>
    </div>
@endsection
