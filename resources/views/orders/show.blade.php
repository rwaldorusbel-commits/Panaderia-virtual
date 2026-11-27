@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-2">Pedido {{ $order->code }}</h1>
    <p class="mb-4">Estado: <strong>{{ $order->status->label() }}</strong> ·
        Pago: {{ $order->payment_method->label() }} ({{ $order->payment?->status }})</p>

    <div class="bg-white rounded shadow p-4">
        @foreach ($order->items as $i)
            <div class="flex justify-between border-b py-2">
                <span>{{ $i->quantity }} × {{ $i->name }}</span>
                <span>S/ {{ number_format($i->price * $i->quantity, 2) }}</span>
            </div>
        @endforeach
        <p class="text-right mt-2">Delivery: S/ {{ number_format($order->delivery_fee, 2) }}</p>
        <p class="text-right font-bold">Total: S/ {{ number_format($order->total, 2) }}</p>
    </div>
@endsection
