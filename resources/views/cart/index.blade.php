@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Tu carrito</h1>

    @forelse ($cart->items as $item)
        <div class="bg-white rounded shadow p-3 mb-2 flex items-center justify-between gap-4">
            <span class="flex-1">{{ $item->product->name }}</span>
            <form method="POST" action="{{ route('cart.update', $item) }}" class="flex gap-2">
                @csrf @method('PATCH')
                <input type="number" name="quantity" value="{{ $item->quantity }}" min="0" class="border rounded w-20 p-1">
                <button class="bg-stone-200 rounded px-3">Actualizar</button>
            </form>
            <span>S/ {{ number_format($item->product->price * $item->quantity, 2) }}</span>
            <form method="POST" action="{{ route('cart.remove', $item) }}">
                @csrf @method('DELETE')
                <button class="text-red-600">Quitar</button>
            </form>
        </div>
    @empty
        <p>Tu carrito está vacío.</p>
    @endforelse

    @if ($cart->items->isNotEmpty())
        <div class="text-right mt-4">
            <p class="text-xl font-bold mb-2">Subtotal: S/ {{ number_format($cart->subtotal(), 2) }}</p>
            <a href="{{ route('checkout.index') }}" class="bg-amber-600 text-white rounded px-6 py-2 inline-block">Ir a pagar</a>
        </div>
    @endif
@endsection
