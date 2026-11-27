@extends('layouts.app')

@section('content')
    <div class="bg-white rounded shadow p-8 text-center">
        <h1 class="text-2xl font-bold mb-2">¡Pedido recibido! 🎉</h1>
        <p>Tu código es <strong>{{ $order->code }}</strong></p>
        <p class="mb-4">Total: S/ {{ number_format($order->total, 2) }}</p>
        <a href="{{ route('orders.show', $order) }}" class="bg-amber-600 text-white rounded px-6 py-2 inline-block">Ver seguimiento</a>
    </div>
@endsection
