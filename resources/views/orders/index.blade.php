@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Mis pedidos</h1>

    @forelse ($orders as $o)
        <a href="{{ route('orders.show', $o) }}" class="bg-white rounded shadow p-3 mb-2 flex justify-between">
            <span>{{ $o->code }} · {{ $o->created_at->format('d/m/Y H:i') }}</span>
            <span>{{ $o->status->label() }} · S/ {{ number_format($o->total, 2) }}</span>
        </a>
    @empty
        <p>Aún no tienes pedidos.</p>
    @endforelse

    {{ $orders->links() }}
@endsection
