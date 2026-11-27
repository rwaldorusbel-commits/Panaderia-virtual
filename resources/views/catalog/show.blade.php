@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 grid md:grid-cols-2 gap-6">
        <div class="h-64 bg-amber-100 rounded flex items-center justify-center text-7xl">🍞</div>
        <div>
            <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
            <p class="text-stone-500 mb-2">{{ $product->category->name }}</p>
            <p class="mb-4">{{ $product->description }}</p>
            <p class="text-2xl text-amber-700 font-bold mb-4">S/ {{ number_format($product->price, 2) }}</p>

            <form method="POST" action="{{ route('cart.add', $product) }}" class="flex gap-2">
                @csrf
                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="border rounded w-20 p-2">
                <button class="bg-amber-600 text-white rounded px-6">Agregar al carrito</button>
            </form>
        </div>
    </div>
@endsection
