<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar · TANTA WASI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-cover bg-center bg-fixed"
      style="background-image: linear-gradient(rgba(255,244,214,.65), rgba(255,244,214,.65)), url('{{ asset('images/fondo.png') }}');">

    <div class="w-full max-w-md bg-white/95 backdrop-blur rounded-3xl shadow-2xl shadow-amber-900/20 p-10">

        <div class="text-center mb-8">
            <img src="{{ asset('images/logo.png') }}" alt="Tanta Wasi"
                 class="w-28 h-28 object-contain mx-auto mb-3">
            <h1 class="text-3xl font-extrabold tracking-wide text-stone-800">TANTA WASI</h1>
            <p class="text-stone-500 text-sm mt-1">Inicia sesión para continuar</p>
        </div>

        @if (session('status'))
            <div class="bg-green-100 text-green-800 p-3 rounded-xl mb-4 text-sm">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded-xl mb-4 text-sm">
                @foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="grid gap-5">
            @csrf

            <label class="text-sm font-medium text-stone-700">Correo electrónico
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="mt-1 w-full border border-stone-300 rounded-xl px-4 py-3 transition focus:outline-none focus:border-amber-500 focus:ring-4 focus:ring-amber-200">
            </label>

          <label class="text-sm font-medium text-stone-700">Contraseña
    <div class="relative">
        <input id="password" type="password" name="password" required autocomplete="current-password"
               class="mt-1 w-full border border-stone-300 rounded-xl px-4 py-3 pr-20 transition focus:outline-none focus:border-amber-500 focus:ring-4 focus:ring-amber-200">
        <button type="button" onclick="const p=document.getElementById('password'); p.type = p.type==='password' ? 'text' : 'password'; this.textContent = p.type==='password' ? 'Ver' : 'Ocultar';"
                class="absolute right-3 top-1/2 -translate-y-1/4 text-sm text-amber-700 font-semibold">Ver</button>
    </div>
</label>
            <div class="flex items-center justify-between text-sm">
    <label class="flex items-center gap-2 text-stone-600">
        <input type="checkbox" name="remember" class="rounded border-stone-300 text-amber-600 focus:ring-amber-500">
        Recordarme
    </label>
    @if (Route::has('password.request'))
        <a href="{{ route('password.request') }}" class="text-amber-700 hover:underline">¿Olvidaste tu contraseña?</a>
    @endif
</div>


            <button class="bg-gradient-to-r from-amber-500 to-amber-600 text-white font-semibold rounded-xl py-3 shadow-md transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-amber-600/40">
                Ingresar
            </button>
        </form>

        <p class="text-center text-sm text-stone-600 mt-8">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}" class="text-amber-700 font-semibold hover:underline">Regístrate</a>
        </p>
    </div>
</body>
</html>
