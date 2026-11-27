<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar · Panadería Virtual</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-amber-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
        <div class="text-center mb-6">
            <div class="text-5xl mb-2">🥖</div>
            <h1 class="text-2xl font-bold text-stone-800">Panadería Virtual</h1>
            <p class="text-stone-500 text-sm">Inicia sesión para continuar</p>
        </div>

        @if (session('status'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-sm">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4 text-sm">
                @foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="grid gap-4">
            @csrf

            <label class="text-sm font-medium text-stone-700">Correo electrónico
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="mt-1 w-full border border-stone-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
            </label>

            <label class="text-sm font-medium text-stone-700">Contraseña
                <input type="password" name="password" required autocomplete="current-password"
                       class="mt-1 w-full border border-stone-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
            </label>

            <label class="flex items-center gap-2 text-sm text-stone-600">
                <input type="checkbox" name="remember" class="rounded border-stone-300">
                Recordarme
            </label>

            <button class="bg-amber-600 hover:bg-amber-700 text-white font-semibold rounded-lg py-2">
                Ingresar
            </button>
        </form>

        <p class="text-center text-sm text-stone-600 mt-6">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}" class="text-amber-700 font-semibold hover:underline">Regístrate</a>
        </p>
    </div>
</body>
</html>
