@extends('store.layouts.app')

@section('title', 'Inicio | BallesTech')

@section('content')

<!-- Hero -->
<section class="bg-gradient-to-br from-indigo-700 via-indigo-600 to-violet-600 text-white">

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-20 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-28">

        <div>

            <span class="inline-flex rounded-full bg-white/15 px-4 py-2 text-sm font-semibold backdrop-blur">
                Tecnología para todos
            </span>

            <h1 class="mt-6 text-4xl font-black leading-tight sm:text-5xl lg:text-6xl">
                Tecnología sin límites
            </h1>

            <p class="mt-5 max-w-xl text-lg text-indigo-100">
                Encontrá celulares, notebooks, accesorios y mucho más al mejor precio.
            </p>

            <div class="mt-8 flex flex-wrap gap-4">

                <a
                    href="{{ route('store.catalog') }}"
                    class="rounded-xl bg-white px-7 py-3 font-bold text-indigo-700 transition hover:bg-indigo-50"
                >
                    Comprar ahora
                </a>

                <a
                    href="{{ route('store.catalog') }}"
                    class="rounded-xl border border-white/40 px-7 py-3 font-bold text-white transition hover:bg-white/10"
                >
                    Ver catálogo
                </a>

            </div>

        </div>

        <div class="hidden lg:block">

            <div class="rounded-3xl border border-white/20 bg-white/10 p-10 shadow-2xl backdrop-blur">

                <div class="grid grid-cols-2 gap-5">

                    <div class="rounded-2xl bg-white p-6 text-center text-gray-900 shadow-lg">
                        <div class="text-5xl">📱</div>
                        <p class="mt-3 font-bold">Celulares</p>
                    </div>

                    <div class="rounded-2xl bg-white p-6 text-center text-gray-900 shadow-lg">
                        <div class="text-5xl">💻</div>
                        <p class="mt-3 font-bold">Notebooks</p>
                    </div>

                    <div class="rounded-2xl bg-white p-6 text-center text-gray-900 shadow-lg">
                        <div class="text-5xl">🎧</div>
                        <p class="mt-3 font-bold">Audio</p>
                    </div>

                    <div class="rounded-2xl bg-white p-6 text-center text-gray-900 shadow-lg">
                        <div class="text-5xl">⌚</div>
                        <p class="mt-3 font-bold">Smartwatch</p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Categorías -->
<section class="px-4 py-16 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl">

        <div class="mb-10">

            <h2 class="text-3xl font-black text-gray-900">
                Categorías destacadas
            </h2>

            <p class="mt-2 text-gray-600">
                Elegí la tecnología que mejor se adapta a vos.
            </p>

        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

            <a
                href="{{ route('store.catalog') }}"
                class="group rounded-2xl border border-gray-200 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg"
            >
                <div class="text-5xl">📱</div>

                <h3 class="mt-5 text-xl font-bold text-gray-900 group-hover:text-indigo-600">
                    Celulares
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Últimos modelos y las mejores marcas.
                </p>
            </a>

            <a
                href="{{ route('store.catalog') }}"
                class="group rounded-2xl border border-gray-200 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg"
            >
                <div class="text-5xl">💻</div>

                <h3 class="mt-5 text-xl font-bold text-gray-900 group-hover:text-indigo-600">
                    Notebooks
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Equipos para estudiar, trabajar y jugar.
                </p>
            </a>

            <a
                href="{{ route('store.catalog') }}"
                class="group rounded-2xl border border-gray-200 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg"
            >
                <div class="text-5xl">🎧</div>

                <h3 class="mt-5 text-xl font-bold text-gray-900 group-hover:text-indigo-600">
                    Accesorios
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Cargadores, auriculares y mucho más.
                </p>
            </a>

            <a
                href="{{ route('store.catalog') }}"
                class="group rounded-2xl border border-gray-200 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg"
            >
                <div class="text-5xl">🎮</div>

                <h3 class="mt-5 text-xl font-bold text-gray-900 group-hover:text-indigo-600">
                    Gaming
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Productos pensados para jugadores.
                </p>
            </a>

        </div>

    </div>

</section>

<!-- Beneficios -->
<section class="border-y border-gray-200 bg-white px-4 py-14 sm:px-6 lg:px-8">

    <div class="mx-auto grid max-w-7xl gap-8 sm:grid-cols-2 lg:grid-cols-4">

        <div class="flex items-start gap-4">
            <div class="text-3xl">🚚</div>

            <div>
                <h3 class="font-bold text-gray-900">
                    Envíos a todo el país
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Recibí tu compra donde estés.
                </p>
            </div>
        </div>

        <div class="flex items-start gap-4">
            <div class="text-3xl">💳</div>

            <div>
                <h3 class="font-bold text-gray-900">
                    Medios de pago
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Diferentes opciones para comprar.
                </p>
            </div>
        </div>

        <div class="flex items-start gap-4">
            <div class="text-3xl">🛡️</div>

            <div>
                <h3 class="font-bold text-gray-900">
                    Compra segura
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Tus datos siempre protegidos.
                </p>
            </div>
        </div>

        <div class="flex items-start gap-4">
            <div class="text-3xl">⚡</div>

            <div>
                <h3 class="font-bold text-gray-900">
                    Atención rápida
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Estamos para ayudarte.
                </p>
            </div>
        </div>

    </div>

</section>

<!-- Llamado final -->
<section class="px-4 py-16 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl rounded-3xl bg-gray-900 px-8 py-14 text-center text-white">

        <h2 class="text-3xl font-black sm:text-4xl">
            Encontrá tu próximo equipo
        </h2>

        <p class="mx-auto mt-4 max-w-2xl text-gray-300">
            Explorá nuestro catálogo y descubrí productos seleccionados para vos.
        </p>

        <a
            href="{{ route('store.catalog') }}"
            class="mt-8 inline-block rounded-xl bg-indigo-600 px-7 py-3 font-bold text-white transition hover:bg-indigo-500"
        >
            Explorar catálogo
        </a>

    </div>

</section>

@endsection