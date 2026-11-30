@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Categorías</h1>
        <a href="{{ route('admin.categories.create') }}" class="bg-amber-600 text-white px-4 py-2 rounded">+ Nueva</a>
    </div>

    <div class="bg-white rounded-lg shadow divide-y">
        @foreach ($categories as $c)
            <div class="flex justify-between items-center p-4">
                <div>
                    <span class="font-semibold">{{ $c->name }}</span>
                    <span class="text-sm text-gray-500">({{ $c->products_count }} productos)</span>
                </div>
                <form method="POST" action="{{ route('admin.categories.destroy', $c) }}"
                      onsubmit="return confirm('¿Eliminar esta categoría?')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 hover:underline">Eliminar</button>
                </form>
            </div>
        @endforeach
    </div>
@endsection
