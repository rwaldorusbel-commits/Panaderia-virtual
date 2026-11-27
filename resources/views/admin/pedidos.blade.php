<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pedidos - Panadería Virtual</title>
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
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Lista de Pedidos</h1>
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Volver al Panel</a>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead class="bg-gray-100 border-b border-gray-200">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Código</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Cliente</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pedidos as $pedido)
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-5 py-4 text-sm font-bold text-gray-900">{{ $pedido->code ?? $pedido->id }}</td>
                        <td class="px-5 py-4 text-sm">{{ $pedido->user->name ?? 'Cliente' }}</td>
                        <td class="px-5 py-4 text-sm">${{ $pedido->total }}</td>
                        <td class="px-5 py-4 text-sm">
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">{{ $pedido->status ?? 'Completado' }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-5 py-4 text-center text-gray-500">No hay pedidos registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
