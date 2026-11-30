<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel de Administración - Panadería Virtual</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-[#a0522d] text-white p-4 shadow-md flex justify-between items-center">
       <a href="{{ route('filament.admin.resources.categories.index') }}" class="text-purple-500 text-sm font-semibold hover:underline mt-2 inline-block">Ver lista &rarr;</a>
            🥖 Panadería Virtual <span class="text-sm bg-orange-700 px-2 py-1 rounded">Admin</span>
        </a>
        <div class="flex gap-4">
            <a href="/tienda" class="hover:underline">Ir a la tienda</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="hover:underline">Salir</button>
            </form>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto p-8">
        @if (session('status'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                @foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
