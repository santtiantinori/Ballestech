@extends('store.layouts.app')

@section('title', 'Mis pedidos | BallesTech')

@section('content')

<section class="px-4 py-10 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl">

        <div class="mb-8">

            <h1 class="text-4xl font-black text-gray-900">
                Mis pedidos
            </h1>

            <p class="mt-2 text-gray-600">
                Consultá el estado y el detalle de tus compras.
            </p>

        </div>

        @if ($orders->count())

            <div class="space-y-5">

                @foreach ($orders as $order)

                    <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

                        <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-center">

                            <div class="grid flex-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Pedido
                                    </p>

                                    <p class="mt-1 text-xl font-black text-gray-900">
                                        #{{ $order->id }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Fecha
                                    </p>

                                    <p class="mt-1 font-semibold text-gray-900">
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Estado
                                    </p>

                                    @php
                                        $statusClasses = match ($order->status) {
                                            'pagado' => 'bg-blue-100 text-blue-700',
                                            'enviado' => 'bg-purple-100 text-purple-700',
                                            'entregado' => 'bg-green-100 text-green-700',
                                            'cancelado' => 'bg-red-100 text-red-700',
                                            default => 'bg-yellow-100 text-yellow-700',
                                        };
                                    @endphp

                                    <span class="mt-1 inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $statusClasses }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>

                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Total
                                    </p>

                                    <p class="mt-1 text-xl font-black text-indigo-600">
                                        ${{ number_format($order->total, 0, ',', '.') }}
                                    </p>
                                </div>

                            </div>

                            <div class="flex flex-col gap-3 sm:flex-row">

                                <a
                                    href="{{ route('store.order.detail', $order) }}"
                                    class="rounded-xl border border-indigo-200 px-5 py-3 text-center font-bold text-indigo-600 transition hover:bg-indigo-50"
                                >
                                    Ver detalle
                                </a>

                                <a
                                    href="{{ route('store.order.invoice', $order) }}"
                                    class="rounded-xl bg-gray-900 px-5 py-3 text-center font-bold text-white transition hover:bg-gray-800"
                                >
                                    Descargar factura
                                </a>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>

        @else

            <div class="rounded-3xl border border-gray-200 bg-white px-6 py-16 text-center shadow-sm">

                <div class="text-6xl">
                    📦
                </div>

                <h2 class="mt-6 text-2xl font-black text-gray-900">
                    Todavía no tenés pedidos
                </h2>

                <p class="mx-auto mt-3 max-w-md text-gray-500">
                    Cuando realices una compra, vas a poder verla y descargar su factura desde acá.
                </p>

                <a
                    href="{{ route('store.catalog') }}"
                    class="mt-8 inline-block rounded-xl bg-indigo-600 px-7 py-3 font-bold text-white transition hover:bg-indigo-700"
                >
                    Explorar catálogo
                </a>

            </div>

        @endif

    </div>

</section>

@endsection