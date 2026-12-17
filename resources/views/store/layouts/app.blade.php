<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'BallesTech')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 text-gray-900">

    <!-- Header -->
    <header class="sticky top-0 z-50 border-b border-gray-200 bg-white/95 backdrop-blur">

        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">

            <!-- Logo -->
            <a href="{{ route('store.home') }}"
               class="text-2xl font-black tracking-tight text-indigo-600">
                BALLESTECH
            </a>

            <!-- Menú -->
            <nav class="hidden md:flex items-center gap-8">

                <a href="{{ route('store.home') }}"
                   class="font-medium text-gray-700 hover:text-indigo-600 transition">
                    Inicio
                </a>

                <a href="{{ route('store.catalog') }}"
                   class="font-medium text-gray-700 hover:text-indigo-600 transition">
                    Catálogo
                </a>

                @auth('client')

                    @auth('client')

                        <div class="relative group">

                            <button
                                type="button"
                                class="flex items-center gap-2 font-medium text-gray-700 transition hover:text-indigo-600"
                            >
                                👤 {{ auth('client')->user()->name }}
                                <span class="text-xs">▼</span>
                            </button>

                            <div
                                class="invisible absolute right-0 top-full z-50 mt-3 w-56
                                    translate-y-2 rounded-xl border border-gray-200 bg-white
                                    p-2 opacity-0 shadow-xl transition-all duration-200
                                    group-hover:visible group-hover:translate-y-0 group-hover:opacity-100"
                            >

                                <a
                                    href="{{ route('store.profile') }}"
                                    class="block rounded-lg px-4 py-3 text-sm text-gray-700 hover:bg-gray-100"
                                >
                                    👤 Mi perfil
                                </a>

                                <a
                                    href="{{ route('store.orders') }}"
                                    class="block rounded-lg px-4 py-3 text-sm text-gray-700 hover:bg-gray-100"
                                >
                                    📦 Mis pedidos
                                </a>

                                <a
                                    href="{{ route('store.favorites.index') }}"
                                    class="block rounded-lg px-4 py-3 text-sm text-gray-700 hover:bg-gray-100"
                                >
                                    ❤️ Favoritos
                                </a>

                                <div class="my-2 border-t border-gray-200"></div>

                                <form
                                    method="POST"
                                    action="{{ route('store.logout') }}"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="block w-full rounded-lg px-4 py-3 text-left text-sm
                                            font-medium text-red-600 hover:bg-red-50"
                                    >
                                        🚪 Cerrar sesión
                                    </button>

                                </form>

                            </div>

                        </div>

                    @endauth

                @endauth

            </nav>

            <!-- Acciones -->
            <div class="flex items-center gap-3">

                @guest('client')

                    <a href="{{ route('store.login') }}"
                       class="rounded-lg px-4 py-2 font-medium text-gray-700 hover:bg-gray-100 transition">
                        Ingresar
                    </a>

                    <a href="{{ route('store.register') }}"
                       class="rounded-lg bg-indigo-600 px-5 py-2 font-semibold text-white hover:bg-indigo-700 transition">
                        Registrarse
                    </a>

                @else

                    <span class="font-medium">
                        {{ auth('client')->user()->name }}
                    </span>

                    <form method="POST" action="{{ route('store.logout') }}">
                        @csrf

                        <button
                            class="rounded-lg bg-red-500 px-4 py-2 text-white hover:bg-red-600 transition">
                            Salir
                        </button>

                    </form>

                @endguest

                <!-- Contador dinámico del carrito -->
                @php
                    $cartCount = 0;

                    if (auth('client')->check()) {
                        $cart = \App\Models\Cart::where(
                            'client_id',
                            auth('client')->id()
                        )->first();

                        if ($cart) {
                            $cartCount = $cart->items()->sum('quantity');
                        }
                    }
                @endphp

                <!-- Carrito -->
                <a href="{{ route('store.cart') }}"
                   class="relative rounded-lg border p-2 hover:bg-gray-100 transition">

                    🛒

                    <span
                        class="absolute -right-2 -top-2 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-xs text-white">
                        {{ $cartCount }}
                    </span>

                </a>

            </div>

        </div>

    </header>

    <!-- Contenido -->
    <main>

        @yield('content')

    </main>

    <!-- Footer -->
    <footer class="mt-20 border-t bg-white">

        <div class="mx-auto max-w-7xl px-6 py-10">

            <div class="flex flex-col items-center justify-between gap-4 md:flex-row">

                <div>

                    <h3 class="text-xl font-bold text-indigo-600">
                        BallesTech
                    </h3>

                    <p class="text-sm text-gray-500">
                        Tecnología • Celulares • Notebooks • Accesorios
                    </p>

                </div>

                <p class="text-sm text-gray-500">
                    © {{ date('Y') }} BallesTech. Todos los derechos reservados.
                </p>

            </div>

        </div>

    </footer>

</body>
</html>