<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Insumo - Panadería Virtual</title>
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

    <!-- Contenedor del Formulario -->
    <div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <h1 class="text-2xl font-bold text-gray-800">Agregar Nuevo Insumo</h1>
            <a href="{{ route('admin.insumos') }}" class="text-gray-500 hover:text-gray-700 text-sm">
                <i class="fa-solid fa-arrow-left"></i> Volver a la lista
            </a>
        </div>

        <form action="{{ route('admin.insumos.store') }}" method="POST">
            @csrf

            <!-- Campo Nombre -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Nombre del Insumo</label>
                <input type="text" name="name" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required placeholder="Ej: Harina de trigo">
            </div>

            <!-- Campos Stock y Unidad -->
            <div class="mb-4 flex gap-4">
                <div class="w-1/2">
                    <label class="block text-gray-700 font-bold mb-2">Stock Actual</label>
                    <input type="number" step="0.01" name="stock" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="w-1/2">
                    <label class="block text-gray-700 font-bold mb-2">Unidad (kg, lt, ud)</label>
                    <input type="text" name="unit" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required placeholder="Ej: kg">
                </div>
            </div>

            <!-- Campo Costo -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Costo por Unidad ($)</label>
                <input type="number" step="0.01" name="cost_per_unit" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <!-- Botones -->
            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('admin.insumos') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300 transition">Cancelar</a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
                    <i class="fa-solid fa-save mr-1"></i> Guardar Insumo
                </button>
            </div>
        </form>
    </div>
</body>
</html>
