@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-4">Pan fresco a tu puerta</h1>

    <div class="flex gap-2 mb-6 flex-wrap">
        @foreach ($categories as $c)
            <a href="{{ route('catalog.category', $c) }}" class="bg-white px-3 py-1 rounded-full shadow">{{ $c->name }}</a>
        @endforeach
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach ($featured as $p)
            <x-product-card :product="$p" />
        @endforeach
    </div>
@endsection
