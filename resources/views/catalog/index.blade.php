@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">{{ $current?->name ?? 'Todos los productos' }}</h1>

    <div class="flex gap-2 mb-6 flex-wrap">
        <a href="{{ route('catalog.index') }}" class="bg-white px-3 py-1 rounded-full shadow">Todos</a>
        @foreach ($categories as $c)
            <a href="{{ route('catalog.category', $c) }}" class="bg-white px-3 py-1 rounded-full shadow">{{ $c->name }}</a>
        @endforeach
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach ($products as $p)
            <x-product-card :product="$p" />
        @endforeach
    </div>

    <div class="mt-6">{{ $products->links() }}</div>

    @if($current?->slug === 'tortas')
        <x-cake-customizer />
    @endif
@endsection
