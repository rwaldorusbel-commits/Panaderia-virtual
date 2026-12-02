<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - TANTA WASI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-[#a0522d] text-white p-4 shadow-md flex justify-between items-center">
        <h1 class="text-2xl font-bold flex items-center gap-2">🥖 TANTA WASI <span class="text-sm bg-orange-700 px-2 py-1 rounded">Admin</span></h1>
        <div class="flex gap-4">
            <a href="{{ route('catalog.index') }}" class="hover:underline">Ir a la tienda</a>
            <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="hover:underline">Salir</button></form>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto p-8">

        <!-- Mensaje de éxito -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Mensaje al actualizar stock -->
        @if(session('status'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                @foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach
            </div>
        @endif

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Lista de Productos</h1>
            <div class="flex gap-2">
                <a href="{{ route('admin.productos.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                    <i class="fa-solid fa-plus mr-1"></i> Nuevo Producto
                </a>
                <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Volver al Panel</a>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead class="bg-gray-100 border-b border-gray-200">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nombre</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Precio</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Stock</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $producto)
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-5 py-4 text-sm">{{ $producto->id }}</td>
                        <td class="px-5 py-4 text-sm font-medium text-gray-900">{{ $producto->name }}</td>
                        <td class="px-5 py-4 text-sm">S/ {{ number_format($producto->price, 2) }}</td>

                        <!-- Stock editable -->
                        <td class="px-5 py-4 text-sm">
                            <form method="POST" action="{{ route('admin.productos.stock', $producto) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="stock" value="{{ $producto->stock }}" min="0"
                                       class="w-20 border rounded px-2 py-1 text-sm {{ $producto->stock <= 0 ? 'border-red-400 bg-red-50' : ($producto->stock <= 5 ? 'border-amber-400 bg-amber-50' : '') }}">
                                <button class="bg-amber-600 text-white text-sm px-3 py-1 rounded hover:bg-amber-700">Guardar</button>
                            </form>
                            @if($producto->stock <= 0)
                                <span class="text-xs text-red-600 font-semibold">Agotado</span>
                            @elseif($producto->stock <= 5)
                                <span class="text-xs text-amber-600 font-semibold">Stock bajo</span>
                            @endif
                        </td>

                        <td class="px-5 py-4 text-sm text-center">
                            <!-- Botón Editar -->
                            <a href="{{ route('admin.productos.edit', $producto) }}" class="text-blue-600 hover:text-blue-900 mr-3" title="Editar">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <!-- Botón Eliminar -->
                            <form action="{{ route('admin.productos.destroy', $producto) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Seguro que deseas eliminar este producto?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" title="Eliminar">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-4 text-center text-gray-500">No hay productos registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
