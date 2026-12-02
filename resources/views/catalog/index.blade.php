@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">{{ $current?->name ?? 'Todos los productos' }}</h1>

    <div class="flex gap-2 mb-6 flex-wrap">
        <a href="{{ route('catalog.index') }}"
           class="px-4 py-1 rounded-full shadow transition {{ $current ? 'bg-white hover:bg-amber-100' : 'bg-amber-600 text-white' }}">
            Todos
        </a>
        @foreach ($categories as $c)
            <a href="{{ route('catalog.category', $c) }}"
               class="px-4 py-1 rounded-full shadow transition {{ $current?->id === $c->id ? 'bg-amber-600 text-white' : 'bg-white hover:bg-amber-100' }}">
                {{ $c->name }}
            </a>
        @endforeach
    </div>

    {{-- NUEVO: mensaje cuando se usa el buscador --}}
    @if(request('q'))
        <p class="mb-4 text-stone-600">
            Resultados para "<strong>{{ request('q') }}</strong>": {{ $products->total() }}
            <a href="{{ route('catalog.index') }}" class="ml-2 text-amber-700 hover:underline">Limpiar búsqueda</a>
        </p>
    @endif

    {{-- CAMBIADO: @foreach por @forelse para mostrar aviso si no hay resultados --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 items-stretch">
        @forelse ($products as $p)
            <x-product-card :product="$p" />
        @empty
            <p class="col-span-full text-center text-stone-500 py-10">No encontramos productos con ese nombre.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $products->links() }}</div>

    @if($current?->slug === 'tortas')
        <x-cake-customizer />
    @endif
@endsection
