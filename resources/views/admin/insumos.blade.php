<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insumos - Panadería Virtual</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Menú Superior -->
    <nav class="bg-[#a0522d] text-white p-4 shadow-md flex justify-between items-center">
        <h1 class="text-2xl font-bold flex items-center gap-2">
            🥖 Panadería Virtual <span class="text-sm bg-orange-700 px-2 py-1 rounded">Admin</span>
        </h1>
        <div class="flex gap-4">
            <a href="{{ route('catalog.index') }}" class="hover:underline">Ir a la tienda</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="hover:underline">Salir</button>
            </form>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto p-8">

        <!-- Mensaje de éxito al guardar -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Lista de Insumos</h1>
            <div class="flex gap-2">
                <!-- 👇 AQUÍ ESTÁ EL BOTÓN QUE FALTABA -->
                <a href="{{ route('admin.insumos.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                    <i class="fa-solid fa-plus mr-1"></i> Nuevo Insumo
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
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Stock</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Costo / Unidad</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($insumos as $insumo)
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-5 py-4 text-sm">{{ $insumo->id }}</td>
                        <td class="px-5 py-4 text-sm font-medium text-gray-900">{{ $insumo->name }}</td>
                        <td class="px-5 py-4 text-sm">{{ $insumo->stock }} {{ $insumo->unit }}</td>
                        <td class="px-5 py-4 text-sm">${{ $insumo->cost_per_unit }}</td>
                        <td class="px-5 py-4 text-sm text-center">
                            <!-- 👇 BOTONES DE ACCIÓN CORREGIDOS -->
                            <a href="{{ route('admin.insumos.edit', $insumo) }}" class="text-blue-600 hover:text-blue-900 mr-3" title="Editar">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('admin.insumos.destroy', $insumo) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Seguro que deseas eliminar este insumo?');">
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
                        <td colspan="5" class="px-5 py-4 text-center text-gray-500 py-8">
                            <i class="fa-solid fa-wheat-awn text-4xl text-gray-300 mb-3 block"></i>
                            No hay insumos registrados. Haz clic en "Nuevo Insumo" para agregar uno.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
