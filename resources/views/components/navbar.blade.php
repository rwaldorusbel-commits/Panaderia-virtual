<nav class="bg-amber-700 text-white">
    <div class="max-w-6xl mx-auto p-4 flex items-center justify-between">
        <a href="{{ route('home') }}" class="font-bold text-xl">🥖 Panadería Virtual</a>
        <div class="flex gap-4 items-center">
            <a href="{{ route('catalog.index') }}">Tienda</a>
            <a href="{{ route('cart.index') }}">Carrito</a>
            @auth
                @if (auth()->user()->is_admin)
                    <a href="{{ url('/admin') }}">Panel admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button>Salir</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
