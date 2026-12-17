@extends('store.layouts.app')

@section('title', 'Mi cuenta | BallesTech')

@section('content')

@php
    $lastStatusClasses = match (strtolower($lastOrder?->status ?? '')) {
        'pendiente'  => 'bg-amber-100 text-amber-800',
        'pagado'     => 'bg-blue-100 text-blue-700',
        'preparando' => 'bg-orange-100 text-orange-700',
        'enviado'    => 'bg-purple-100 text-purple-700',
        'entregado'  => 'bg-green-100 text-green-700',
        'cancelado'  => 'bg-red-100 text-red-700',
        default      => 'bg-gray-100 text-gray-600',
    };
@endphp

<section class="px-4 py-12 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl">

        {{-- CABECERA --}}
        <div
        class="relative mb-10 overflow-hidden rounded-3xl px-12 py-10 text-white shadow-2xl"
        style="background-color: #050505;"
>

            {{-- brillo suave de fondo --}}
            <div class="absolute inset-0 opacity-20">
                <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-indigo-600 blur-3xl"></div>
                <div class="absolute -bottom-24 -left-16 h-64 w-64 rounded-full bg-violet-600 blur-3xl"></div>
            </div>

            {{-- contenido --}}
            <div class="relative z-10" style="padding-left: 60px;">

                <p class="text-sm font-bold uppercase tracking-[0.25em] text-indigo-400">
                    Mi cuenta
                </p>

                <h1 class="mt-2 text-6xl font-extrabold text-white">
                    Hola, {{ $client->name }} 👋
                </h1>

                <p class="mt-4 max-w-2xl text-lg leading-relaxed text-gray-300">
                    Desde acá podés revisar tus pedidos, favoritos, compras y datos personales.
                </p>

            </div>

        </div>


        {{-- ESTADÍSTICAS --}}
        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Pedidos --}}
            <a
                href="{{ route('store.orders') }}"
                class="group rounded-3xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-indigo-400 hover:shadow-lg"
            >

                <div class="flex items-start justify-between">

                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Pedidos
                        </p>

                        <p class="mt-3 text-4xl font-black text-gray-900">
                            {{ $ordersCount }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-2xl">
                        📦
                    </div>

                </div>

                <p class="mt-5 text-sm font-semibold text-indigo-600">
                    Ver mis pedidos →
                </p>

            </a>


            {{-- Favoritos --}}
            <a
                href="{{ route('store.favorites.index') }}"
                class="group rounded-3xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-rose-300 hover:shadow-lg"
            >

                <div class="flex items-start justify-between">

                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Favoritos
                        </p>

                        <p class="mt-3 text-4xl font-black text-gray-900">
                            {{ $favoritesCount }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-2xl">
                        ❤️
                    </div>

                </div>

                <p class="mt-5 text-sm font-semibold text-rose-600">
                    Ver favoritos →
                </p>

            </a>


            {{-- Total gastado --}}
            <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">

                <div class="flex items-start justify-between">

                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Total comprado
                        </p>

                        <p class="mt-3 text-3xl font-black text-indigo-600">
                            ${{ number_format($totalSpent, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-green-50 text-2xl">
                        💰
                    </div>

                </div>

                <p class="mt-5 text-sm text-gray-400">
                    No incluye pedidos cancelados.
                </p>

            </div>


            {{-- Último estado --}}
            <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">

                <div class="flex items-start justify-between">

                    <div>
                        <p class="text-sm font-semibold text-gray-500">
                            Último pedido
                        </p>

                        @if($lastOrder)

                            <p class="mt-3 text-3xl font-black text-gray-900">
                                #{{ $lastOrder->id }}
                            </p>

                        @else

                            <p class="mt-3 text-2xl font-black text-gray-400">
                                Sin pedidos
                            </p>

                        @endif
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-purple-50 text-2xl">
                        🚚
                    </div>

                </div>

                @if($lastOrder)

                    <span class="mt-5 inline-flex rounded-full px-3 py-1 text-sm font-bold {{ $lastStatusClasses }}">
                        {{ ucfirst($lastOrder->status) }}
                    </span>

                @endif

            </div>

        </div>


        {{-- CONTENIDO PRINCIPAL --}}
        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_360px]">

            {{-- ÚLTIMO PEDIDO --}}
            <div class="rounded-3xl border border-gray-200 bg-white p-7 shadow-sm">

                <div class="flex items-center justify-between">

                    <div>
                        <h2 class="text-2xl font-black text-gray-900">
                            Último pedido
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Seguí tu compra más reciente.
                        </p>
                    </div>

                    <span class="text-3xl">
                        📦
                    </span>

                </div>


                @if($lastOrder)

                    <div class="mt-7 rounded-2xl border border-gray-200 bg-gray-50 p-6">

                        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

                            <div>

                                <p class="text-xs font-bold uppercase tracking-wide text-gray-400">
                                    Pedido
                                </p>

                                <p class="mt-1 text-2xl font-black text-gray-900">
                                    #{{ $lastOrder->id }}
                                </p>

                                <p class="mt-2 text-sm text-gray-500">
                                    {{ $lastOrder->created_at->format('d/m/Y H:i') }}
                                </p>

                            </div>


                            <div class="sm:text-right">

                                <span class="inline-flex rounded-full px-3 py-1 text-sm font-bold {{ $lastStatusClasses }}">
                                    {{ ucfirst($lastOrder->status) }}
                                </span>

                                <p class="mt-3 text-2xl font-black text-indigo-600">
                                    ${{ number_format($lastOrder->total, 0, ',', '.') }}
                                </p>

                            </div>

                        </div>


                        <div class="mt-6 flex flex-col gap-3 sm:flex-row">

                            <a
                                href="{{ route('store.order.detail', $lastOrder) }}"
                                class="flex-1 rounded-xl bg-indigo-600 px-5 py-3 text-center font-bold text-white transition hover:bg-indigo-700"
                            >
                                Ver detalle
                            </a>

                            <a
                                href="{{ route('store.order.invoice', $lastOrder) }}"
                                class="flex-1 rounded-xl bg-gray-900 px-5 py-3 text-center font-bold text-white transition hover:bg-gray-800"
                            >
                                Descargar factura
                            </a>

                        </div>

                    </div>

                @else

                    <div class="mt-7 rounded-2xl border border-dashed border-gray-300 px-6 py-12 text-center">

                        <div class="text-5xl">
                            🛒
                        </div>

                        <h3 class="mt-4 text-xl font-black text-gray-900">
                            Todavía no hiciste ninguna compra
                        </h3>

                        <p class="mt-2 text-gray-500">
                            Cuando realices un pedido, vas a poder seguirlo desde acá.
                        </p>

                        <a
                            href="{{ route('store.catalog') }}"
                            class="mt-6 inline-block rounded-xl bg-indigo-600 px-6 py-3 font-bold text-white transition hover:bg-indigo-700"
                        >
                            Explorar catálogo
                        </a>

                    </div>

                @endif

            </div>


            {{-- ACCESOS RÁPIDOS --}}
            <aside class="rounded-3xl border border-gray-200 bg-white p-7 shadow-sm">

                <h2 class="text-2xl font-black text-gray-900">
                    Accesos rápidos
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Todo lo importante, en un solo lugar.
                </p>


                <div class="mt-6 space-y-3">

                    <a
                        href="{{ route('store.catalog') }}"
                        class="flex items-center justify-between rounded-xl border border-gray-200 px-4 py-4 font-semibold text-gray-700 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700"
                    >
                        <span>🛍️ Explorar catálogo</span>
                        <span>→</span>
                    </a>

                    <a
                        href="{{ route('store.orders') }}"
                        class="flex items-center justify-between rounded-xl border border-gray-200 px-4 py-4 font-semibold text-gray-700 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700"
                    >
                        <span>📦 Mis pedidos</span>
                        <span>→</span>
                    </a>

                    <a
                        href="{{ route('store.favorites.index') }}"
                        class="flex items-center justify-between rounded-xl border border-gray-200 px-4 py-4 font-semibold text-gray-700 transition hover:border-rose-300 hover:bg-rose-50 hover:text-rose-600"
                    >
                        <span>❤️ Mis favoritos</span>
                        <span>→</span>
                    </a>

                    <a
                        href="{{ route('store.profile') }}"
                        class="flex items-center justify-between rounded-xl border border-gray-200 px-4 py-4 font-semibold text-gray-700 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700"
                    >
                        <span>👤 Editar perfil</span>
                        <span>→</span>
                    </a>

                </div>

            </aside>

        </div>

    </div>

</section>

@endsection