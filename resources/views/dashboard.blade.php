<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración - Panadería Virtual</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Iconos de FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Menú Superior -->
    <nav class="bg-[#a0522d] text-white p-4 shadow-md flex justify-between items-center">
        <h1 class="text-2xl font-bold flex items-center gap-2">
            🥖 Panadería Virtual <span class="text-sm bg-orange-700 px-2 py-1 rounded">Admin</span>
        </h1>
        <div class="flex gap-4">
            <a href="/tienda" class="hover:underline">Ir a la tienda</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="hover:underline">Salir</button>
            </form>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">¡Bienvenido al Panel, {{ auth()->user()->name }}!</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <!-- Tarjeta Productos -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-amber-600 flex items-center gap-4 hover:shadow-lg transition">
                <div class="bg-amber-100 text-amber-600 p-4 rounded-full text-2xl">
                    <i class="fa-solid fa-bread-slice"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Productos</h2>
                    <p class="text-gray-500 text-sm">Gestiona tu catálogo</p>
                    {{-- 👇 Dato dinámico del controlador --}}
                    <p class="text-2xl font-bold text-amber-600 mt-1">Total: {{ $productos }}</p>
                    <a href="{{ route('admin.productos') }}" class="text-amber-600 text-sm font-semibold hover:underline mt-2 inline-block">Ver lista &rarr;</a>
                </div>
            </div>

            <!-- Tarjeta Insumos -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 flex items-center gap-4 hover:shadow-lg transition">
                <div class="bg-blue-100 text-blue-500 p-4 rounded-full text-2xl">
                    <i class="fa-solid fa-wheat-awn"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Insumos</h2>
                    <p class="text-gray-500 text-sm">Controla tu stock</p>
                    <a href="{{ route('admin.insumos') }}" class="text-blue-500 text-sm font-semibold hover:underline mt-2 inline-block">Ver lista &rarr;</a>
                </div>
            </div>

            <!-- Tarjeta Pedidos -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 flex items-center gap-4 hover:shadow-lg transition">
                <div class="bg-green-100 text-green-500 p-4 rounded-full text-2xl">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Pedidos</h2>
                    <p class="text-gray-500 text-sm">Revisa tus ventas</p>
                    {{-- 👇 Dato dinámico del controlador --}}
                    <p class="text-2xl font-bold text-green-500 mt-1">Total: {{ $pedidos }}</p>
                    <a href="{{ route('admin.pedidos') }}" class="text-green-500 text-sm font-semibold hover:underline mt-2 inline-block">Ver lista &rarr;</a>
                </div>
            </div>

            <!-- 👇 NUEVA: Tarjeta Categorías -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500 flex items-center gap-4 hover:shadow-lg transition">
                <div class="bg-purple-100 text-purple-500 p-4 rounded-full text-2xl">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Categorías</h2>
                    <p class="text-gray-500 text-sm">Organiza tu catálogo</p>
                    <a href="{{ route('filament.admin.resources.categories.index') }}" class="text-purple-500 text-sm font-semibold hover:underline mt-2 inline-block">Ver lista &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
