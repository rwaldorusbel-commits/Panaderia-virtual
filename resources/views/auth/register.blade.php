<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear cuenta · Panadería Virtual</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-amber-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
        <div class="text-center mb-6">
            <div class="text-5xl mb-2">🥐</div>
            <h1 class="text-2xl font-bold text-stone-800">Crea tu cuenta</h1>
            <p class="text-stone-500 text-sm">Regístrate para hacer tus pedidos</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="grid gap-4">
            @csrf

            <label class="text-sm font-medium text-stone-700">Nombre completo
                <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       class="mt-1 w-full border border-stone-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('name')<span class="text-red-600 text-xs">{{ $message }}</span>@enderror
            </label>

            <label class="text-sm font-medium text-stone-700">Correo electrónico
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                       class="mt-1 w-full border border-stone-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('email')<span class="text-red-600 text-xs">{{ $message }}</span>@enderror
            </label>

            <label class="text-sm font-medium text-stone-700">Teléfono <span class="text-stone-400">(opcional)</span>
                <input type="text" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                       class="mt-1 w-full border border-stone-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('phone')<span class="text-red-600 text-xs">{{ $message }}</span>@enderror
            </label>

            <label class="text-sm font-medium text-stone-700">Contraseña
                <input type="password" name="password" required autocomplete="new-password"
                       class="mt-1 w-full border border-stone-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                <span class="text-stone-400 text-xs">Mínimo 8 caracteres</span>
                @error('password')<span class="block text-red-600 text-xs">{{ $message }}</span>@enderror
            </label>

            <label class="text-sm font-medium text-stone-700">Confirmar contraseña
                <input type="password" name="password_confirmation" required autocomplete="new-password"
                       class="mt-1 w-full border border-stone-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
            </label>

            <button class="bg-amber-600 hover:bg-amber-700 text-white font-semibold rounded-lg py-2">
                Crear cuenta
            </button>
        </form>

        <p class="text-center text-sm text-stone-600 mt-6">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="text-amber-700 font-semibold hover:underline">Ingresar</a>
        </p>
    </div>
</body>
</html>
