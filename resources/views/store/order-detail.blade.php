@extends('store.layouts.app')

@section('title', 'Pedido #' . $order->id . ' | BallesTech')

@section('content')

<div
    id="order-status-toast"
    class="pointer-events-none fixed right-6 top-24 z-50 hidden max-w-sm
           rounded-2xl border border-gray-200 bg-white px-5 py-4
           shadow-2xl transition-all duration-300"
>
    <div class="flex items-start gap-3">

        <div id="order-toast-icon" class="text-2xl"></div>

        <div>
            <p id="order-toast-title" class="font-black text-gray-900"></p>

            <p id="order-toast-message" class="mt-1 text-sm text-gray-500"></p>
        </div>

    </div>
</div>

@php
    /*
    |--------------------------------------------------------------------------
    | Estado actual
    |--------------------------------------------------------------------------
    */

    $status = strtolower($order->status);

    $statusClasses = match ($status) {
        'pagado'     => 'bg-blue-100 text-blue-700',
        'preparando' => 'bg-orange-100 text-orange-700',
        'enviado'    => 'bg-purple-100 text-purple-700',
        'entregado'  => 'bg-green-100 text-green-700',
        'cancelado'  => 'bg-red-100 text-red-700',
        default      => 'bg-amber-200 text-amber-800',
    };

    /*
    |--------------------------------------------------------------------------
    | Progreso del pedido
    |--------------------------------------------------------------------------
    */

    $statusProgress = match ($status) {
        'pendiente'  => 1,
        'pagado'     => 2,
        'preparando' => 3,
        'enviado'    => 4,
        'entregado'  => 5,
        default      => 1,
    };

    $steps = [
        [
            'title' => 'Pendiente',
            'icon' => '◷',
        ],
        [
            'title' => 'Pago confirmado',
            'icon' => '✓',
        ],
        [
            'title' => 'En preparación',
            'icon' => '◫',
        ],
        [
            'title' => 'Enviado',
            'icon' => '🚚',
        ],
        [
            'title' => 'Entregado',
            'icon' => '✓',
        ],
    ];
@endphp


<section class="px-4 py-10 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl">

        {{-- ========================================= --}}
        {{-- CABECERA --}}
        {{-- ========================================= --}}

        <div class="mb-10 flex flex-col justify-between gap-6 sm:flex-row sm:items-center">

            <div>

                <p class="text-sm font-bold uppercase tracking-wider text-indigo-600">
                    Detalle de compra
                </p>

                <h1 class="mt-2 text-4xl font-black text-gray-900">
                    Pedido #{{ $order->id }}
                </h1>

                <p class="mt-2 flex items-center gap-2 text-gray-500">
                    <span>📅</span>

                    Realizado el
                    {{ $order->created_at->format('d/m/Y') }}
                    a las
                    {{ $order->created_at->format('H:i') }}
                </p>

            </div>


            {{-- Estado --}}
            <div>

                <span
                    class="inline-flex items-center gap-2 rounded-full
                           px-6 py-3 text-base font-bold
                           {{ $statusClasses }}"
                >

                    @if ($status === 'pendiente')
                        <span class="text-xl">◷</span>
                    @endif

                    {{ ucfirst($order->status) }}

                </span>

            </div>

        </div>


        {{-- ========================================= --}}
        {{-- PRODUCTOS + RESUMEN --}}
        {{-- ========================================= --}}

        <div class="grid gap-8 lg:grid-cols-[1fr_390px]">

            {{-- PRODUCTOS --}}
            <div>

                <h2 class="mb-4 text-2xl font-black text-gray-900">
                    Productos
                </h2>


                <div class="space-y-4">

                    @foreach ($order->items as $item)

                        <article
                            class="rounded-3xl border border-gray-200
                                   bg-white p-6 shadow-sm"
                        >

                            <div class="grid gap-6 sm:grid-cols-[170px_1fr]">

                                {{-- Imagen --}}
                                <div
                                    class="flex h-52 w-full items-center
                                           justify-center overflow-hidden
                                           rounded-2xl border border-gray-200
                                           bg-gray-50"
                                >

                                    @if ($item->product?->image)

                                        <img
                                            src="{{ asset('storage/' . $item->product->image) }}"
                                            alt="{{ $item->product->model }}"
                                            class="h-full w-full object-contain p-4"
                                        >

                                    @else

                                        <span class="text-sm text-gray-400">
                                            Sin imagen
                                        </span>

                                    @endif

                                </div>


                                {{-- Información --}}
                                <div class="flex flex-col justify-between">

                                    <div>

                                        <p class="text-xs font-bold uppercase tracking-wide text-indigo-600">
                                            {{ $item->product?->brand?->name ?? 'Sin marca' }}
                                        </p>

                                        <h3 class="mt-2 text-2xl font-black text-gray-900">
                                            {{ $item->product?->model ?? 'Producto no disponible' }}
                                        </h3>


                                        {{-- Características --}}
                                        @if ($item->product?->capacity || $item->product?->color)

                                            <div class="mt-3 flex flex-wrap gap-2">

                                                @if ($item->product?->capacity)

                                                    <span
                                                        class="rounded-lg bg-indigo-50 px-3 py-1
                                                               text-sm font-medium text-indigo-700"
                                                    >
                                                        {{ $item->product->capacity }}
                                                    </span>

                                                @endif


                                                @if ($item->product?->color)

                                                    <span
                                                        class="rounded-lg bg-gray-100 px-3 py-1
                                                               text-sm font-medium text-gray-600"
                                                    >
                                                        {{ $item->product->color }}
                                                    </span>

                                                @endif

                                            </div>

                                        @endif

                                    </div>


                                    {{-- Precio / cantidad / subtotal --}}
                                    <div
                                        class="mt-6 grid grid-cols-3 gap-5
                                               border-t border-gray-200 pt-5"
                                    >

                                        <div>

                                            <p class="text-xs font-semibold uppercase text-gray-400">
                                                Precio unitario
                                            </p>

                                            <p class="mt-1 font-bold text-gray-900">
                                                ${{ number_format($item->unit_price, 0, ',', '.') }}
                                            </p>

                                        </div>


                                        <div>

                                            <p class="text-xs font-semibold uppercase text-gray-400">
                                                Cantidad
                                            </p>

                                            <p class="mt-1 font-bold text-gray-900">
                                                {{ $item->quantity }}
                                            </p>

                                        </div>


                                        <div>

                                            <p class="text-xs font-semibold uppercase text-gray-400">
                                                Subtotal
                                            </p>

                                            <p class="mt-1 text-xl font-black text-indigo-600">

                                                ${{ number_format(
                                                    $item->quantity * $item->unit_price,
                                                    0,
                                                    ',',
                                                    '.'
                                                ) }}

                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            </div>


            {{-- ========================================= --}}
            {{-- RESUMEN --}}
            {{-- ========================================= --}}

            <aside
                class="h-fit rounded-3xl border border-gray-200
                       bg-white p-7 shadow-sm lg:sticky lg:top-28"
            >

                <h2 class="text-2xl font-black text-gray-900">
                    Resumen del pedido
                </h2>


                <div class="mt-7 space-y-5 border-b border-gray-200 pb-6">

                    <div class="flex items-center justify-between">

                        <span class="flex items-center gap-3 text-gray-600">
                            📦 Pedido
                        </span>

                        <span class="font-black text-gray-900">
                            #{{ $order->id }}
                        </span>

                    </div>


                    <div class="flex items-center justify-between">

                        <span class="flex items-center gap-3 text-gray-600">
                            🛍 Productos
                        </span>

                        <span class="font-black text-gray-900">
                            {{ $order->items->sum('quantity') }}
                        </span>

                    </div>


                    <div class="flex items-center justify-between">

                        <span class="flex items-center gap-3 text-gray-600">
                            🚚 Envío
                        </span>

                        <span class="font-bold text-green-600">
                            Gratis
                        </span>

                    </div>

                </div>


                {{-- Total --}}
                <div class="mt-6 flex items-end justify-between">

                    <span class="text-lg font-black text-gray-900">
                        Total
                    </span>

                    <span class="text-3xl font-black text-indigo-600">
                        ${{ number_format($order->total, 0, ',', '.') }}
                    </span>

                </div>


                {{-- Factura --}}
                <a
                    href="{{ route('store.order.invoice', $order) }}"
                    class="mt-7 block w-full rounded-xl bg-gray-900
                           py-3 text-center font-bold text-white
                           transition hover:bg-gray-800"
                >
                    ↓ Descargar factura PDF
                </a>


                {{-- Volver --}}
                <a
                    href="{{ route('store.orders') }}"
                    class="mt-3 block w-full rounded-xl border
                           border-indigo-300 py-3 text-center
                           font-bold text-indigo-600 transition
                           hover:bg-indigo-50"
                >
                    ← Volver a mis pedidos
                </a>

                @if($order->status === 'enviado' && $order->carrier)

                <div class="mt-5 rounded-2xl border border-indigo-100 bg-indigo-50 p-5">

                    <h3 class="flex items-center gap-2 text-lg font-bold text-indigo-900">
                        🚚 Información del envío
                    </h3>

                    <div class="mt-4 space-y-4">

                        <div>
                            <p class="text-xs uppercase tracking-wide text-gray-500">
                                Transportista
                            </p>

                            <p class="mt-1 font-bold text-gray-900">
                                {{ $order->carrier }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs uppercase tracking-wide text-gray-500">
                                Código de seguimiento
                            </p>

                            <p class="mt-1 font-mono text-indigo-700">
                                {{ $order->tracking_number }}
                            </p>
                        </div>

                        @php
                            $trackingUrls = [
                                'Andreani' => 'https://www.andreani.com/#!/informacionEnvio/',
                                'Correo Argentino' => 'https://www.correoargentino.com.ar/formularios/e-commerce',
                                'OCA' => 'https://www.oca.com.ar/Seguimiento',
                                'Correo Andreani' => 'https://www.andreani.com/',
                            ];

                            $trackingUrl = $trackingUrls[$order->carrier] ?? null;
                        @endphp

                        @if($trackingUrl)

                            <a
                                href="{{ $trackingUrl }}"
                                target="_blank"
                                class="block rounded-xl bg-indigo-600 py-3 text-center font-bold text-white transition hover:bg-indigo-700">

                                Seguir envío →

                            </a>

                        @endif

                    </div>

                </div>

                @endif

            </aside>

        </div>


        {{-- ========================================= --}}
        {{-- TIMELINE --}}
        {{-- ========================================= --}}

        @if ($status !== 'cancelado')

            <section
                class="mt-8 rounded-3xl border border-gray-200
                       bg-white p-7 shadow-sm"
            >

                <h2 class="text-2xl font-black text-gray-900">
                    Estado del pedido
                </h2>


                <div class="relative mt-10">

                    {{-- Línea --}}
                    <div
                        class="absolute left-[10%] right-[10%] top-6
                               hidden h-[2px] bg-gray-200 md:block"
                    ></div>


                    {{-- Progreso --}}
                    @php
                        $progressWidth = match ($statusProgress) {
                            1 => '0%',
                            2 => '25%',
                            3 => '50%',
                            4 => '75%',
                            5 => '100%',
                            default => '0%',
                        };
                    @endphp

                    <div
                        class="absolute left-[10%] top-6 hidden h-[2px]
                               bg-amber-400 transition-all duration-500 md:block"
                        style="width: {{ $progressWidth }};"
                    ></div>


                    <div class="relative grid gap-8 md:grid-cols-5">

                        @foreach ($steps as $index => $step)

                            @php
                                $stepNumber = $index + 1;
                                $completed = $statusProgress >= $stepNumber;
                                $current = $statusProgress === $stepNumber;
                            @endphp


                            <div class="flex flex-col items-center text-center">

                                {{-- Círculo --}}
                                <div
                                    class="relative z-10 flex h-12 w-12
                                           items-center justify-center
                                           rounded-full text-lg font-black
                                           transition
                                           {{
                                               $completed
                                                   ? 'bg-amber-200 text-amber-800'
                                                   : 'bg-gray-100 text-gray-400'
                                           }}"
                                >
                                    {{ $step['icon'] }}
                                </div>


                                {{-- Nombre --}}
                                <p
                                    class="mt-3 font-bold
                                           {{
                                               $completed
                                                   ? 'text-gray-900'
                                                   : 'text-gray-500'
                                           }}"
                                >
                                    {{ $step['title'] }}
                                </p>


                                {{-- Estado --}}
                                <p class="mt-1 text-xs text-gray-400">

                                    @if ($current && $stepNumber === 1)

                                        {{ $order->created_at->format('d/m/Y H:i') }}

                                    @elseif ($completed)

                                        Completado

                                    @else

                                        Pendiente

                                    @endif

                                </p>

                            </div>

                        @endforeach

                    </div>

                </div>


                {{-- Ayuda --}}
                <div
                    class="mt-9 rounded-xl border border-gray-200
                           bg-gray-50 px-5 py-4 text-sm text-gray-500"
                >

                    <span class="mr-2">ⓘ</span>

                    Si tenés alguna consulta sobre tu pedido,
                    comunicate con nuestro equipo de atención.

                </div>

            </section>

        @else

            {{-- Pedido cancelado --}}
            <section
                class="mt-8 rounded-3xl border border-red-200
                       bg-red-50 p-7"
            >

                <h2 class="text-xl font-black text-red-700">
                    Pedido cancelado
                </h2>

                <p class="mt-2 text-red-600">
                    Este pedido fue cancelado.
                </p>

            </section>

        @endif

    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const orderId = @json($order->id);
    const currentStatus = @json(strtolower($order->status));

    const storageKey = `ballestech_order_${orderId}_status`;

    const previousStatus = localStorage.getItem(storageKey);

    const toast = document.getElementById('order-status-toast');
    const icon = document.getElementById('order-toast-icon');
    const title = document.getElementById('order-toast-title');
    const message = document.getElementById('order-toast-message');


    const messages = {

        pagado: {
            icon: '💳',
            title: '¡Pago confirmado!',
            message: 'Recibimos el pago y pronto comenzaremos a preparar tu pedido.'
        },

        preparando: {
            icon: '📦',
            title: '¡Estamos preparando tu pedido!',
            message: 'Tu compra está siendo preparada para el despacho.'
        },

        enviado: {
            icon: '🚚',
            title: '¡Tu pedido fue enviado!',
            message: 'Tu paquete ya salió y está viajando hacia vos.'
        },

        entregado: {
            icon: '🎉',
            title: '¡Pedido entregado!',
            message: 'Esperamos que disfrutes tu compra. Gracias por elegir BallesTech.'
        },

        cancelado: {
            icon: '❌',
            title: 'Pedido cancelado',
            message: 'El pedido fue cancelado. Si necesitás ayuda, contactanos.'
        }

    };


    /*
     * La primera vez que visita el pedido
     * simplemente guardamos el estado actual.
     */
    if (previousStatus === null) {

        localStorage.setItem(storageKey, currentStatus);

        return;
    }


    /*
     * Si el ERP cambió el estado desde
     * la última visita del cliente...
     */
    if (previousStatus !== currentStatus) {

        const notification = messages[currentStatus];

        if (notification && toast) {

            icon.textContent = notification.icon;
            title.textContent = notification.title;
            message.textContent = notification.message;

            toast.classList.remove('hidden');

            setTimeout(() => {

                toast.classList.add('opacity-0', 'translate-y-[-10px]');

            }, 4000);

            setTimeout(() => {

                toast.classList.add('hidden');
                toast.classList.remove('opacity-0', 'translate-y-[-10px]');

            }, 4400);
        }

        localStorage.setItem(storageKey, currentStatus);
    }

});
</script>

    @if ($order->address)
        <section class="mx-auto mb-8 max-w-6xl rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="font-semibold">Dirección de envío</h2>
            <p>{{ $order->address->street }}, {{ $order->address->city }} ({{ $order->address->postal_code }})</p>
        </section>
    @endif
@endsection