@php
    $cartCount = auth()->check()
        ? (app(\App\Services\CartService::class)->cart()->items->sum('quantity') ?? 0)
        : 0;
@endphp

<nav class="sticky top-0 z-50 bg-amber-700 text-white shadow-md">
    <div class="max-w-6xl mx-auto px-4 py-2 flex items-center justify-between gap-4">

        <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-xl">
            <img src="{{ asset('images/logo.png') }}" alt="Tanta Wasi" class="h-9 w-9 object-contain">
            TANTA WASI
        </a>


       {{-- Buscador --}}
<form action="{{ route('catalog.index') }}" method="GET" class="flex items-center">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar productos..."
           class="rounded-l-full px-4 py-1.5 text-sm text-stone-800 w-40 sm:w-56 md:w-64 focus:outline-none focus:ring-2 focus:ring-amber-300">
    <button type="submit"
            class="bg-amber-900 hover:bg-amber-950 text-white rounded-r-full px-4 py-1.5 text-sm font-semibold transition">
        🔍 Buscar
    </button>
</form>

        <div class="flex gap-4 items-center text-sm">
            <a href="{{ route('catalog.index') }}"
               class="hover:underline {{ request()->routeIs('catalog.*') ? 'underline font-semibold' : '' }}">Tienda</a>

            @auth
                @if (Route::has('favorites.index'))
                    <a href="{{ route('favorites.index') }}" class="hover:underline">♥ Favoritos</a>
                @endif
                <a href="{{ route('orders.index') }}" class="hover:underline">Mis pedidos</a>
            @endauth

            <a href="{{ route('cart.index') }}" class="relative hover:underline">
                Carrito
                @if($cartCount > 0)
                    <span class="absolute -top-2 -right-4 bg-red-600 text-white text-xs font-bold rounded-full h-5 min-w-5 px-1 flex items-center justify-center">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>

            @auth
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="hover:underline">Panel admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="hover:underline">Salir</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
