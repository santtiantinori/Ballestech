@extends('store.layouts.app')

@section('title', 'Compra confirmada | BallesTech')

@section('content')

<section class="px-4 py-14 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-3xl">

        <div class="rounded-3xl border border-gray-200 bg-white p-8 text-center shadow-lg sm:p-12">

            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-green-100 text-4xl text-green-600">
                ✓
            </div>

            <h1 class="mt-6 text-3xl font-black text-gray-900 sm:text-4xl">
                ¡Gracias por tu compra!
            </h1>

            <p class="mt-3 text-gray-600">
                Tu pedido fue registrado correctamente.
            </p>

            <div class="mt-8 rounded-2xl bg-gray-50 p-6 text-left">

                <div class="flex flex-col justify-between gap-3 border-b border-gray-200 pb-5 sm:flex-row">

                    <div>
                        <p class="text-sm text-gray-500">
                            Número de pedido
                        </p>

                        <p class="mt-1 text-xl font-black text-gray-900">
                            #{{ $order->id }}
                        </p>
                    </div>

                    <div class="sm:text-right">
                        <p class="text-sm text-gray-500">
                            Estado
                        </p>

                        <span class="mt-1 inline-flex rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-700">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                </div>

                <div class="mt-5 space-y-4">

                    @foreach ($order->items as $item)

                        <div class="flex items-start justify-between gap-5">

                            <div>
                                <p class="font-bold text-gray-900">
                                    {{ $item->product->brand?->name }}
                                    {{ $item->product->model }}
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    Cantidad: {{ $item->quantity }}
                                    ·
                                    ${{ number_format($item->unit_price, 0, ',', '.') }} c/u
                                </p>
                            </div>

                            <p class="font-bold text-gray-900">
                                ${{ number_format($item->subtotal, 0, ',', '.') }}
                            </p>

                        </div>

                    @endforeach

                </div>

                <div class="mt-6 flex items-end justify-between border-t border-gray-200 pt-5">

                    <span class="text-lg font-bold text-gray-900">
                        Total
                    </span>

                    <span class="text-3xl font-black text-indigo-600">
                        ${{ number_format($order->total, 0, ',', '.') }}
                    </span>

                </div>

            </div>

            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">

                <a
                    href="{{ route('store.catalog') }}"
                    class="rounded-xl border border-indigo-200 px-6 py-3 font-bold text-indigo-600 transition hover:bg-indigo-50"
                >
                    Seguir comprando
                </a>

                <a
                    href="{{ route('store.order.invoice', $order) }}"
                    class="rounded-xl bg-gray-900 px-6 py-3 font-bold text-white transition hover:bg-gray-800"
                >
                    Descargar factura PDF
                </a>

                <a
                    href="{{ route('store.orders') }}"
                    class="rounded-xl bg-indigo-600 px-6 py-3 font-bold text-white transition hover:bg-indigo-700"
                >
                    Ver mis pedidos
                </a>

            </div>

        </div>

    </div>

</section>

@endsection