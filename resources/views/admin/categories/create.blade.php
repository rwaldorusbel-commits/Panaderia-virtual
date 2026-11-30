@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Nueva categoría</h1>

    <form method="POST" action="{{ route('admin.categories.store') }}" class="bg-white rounded-lg shadow p-6 max-w-md">
        @csrf
        <label class="block text-sm font-semibold mb-1">Nombre</label>
        <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded p-2 mb-4" required>
        <button class="bg-amber-600 text-white px-4 py-2 rounded">Guardar</button>
    </form>
@endsection
