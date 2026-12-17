@extends('store.layouts.app')

@section('title', 'Mi carrito | BallesTech')

@section('content')

<section class="px-4 py-10 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl">

        <div class="mb-8">
            <h1 class="text-4xl font-black text-gray-900">
                Mi carrito
            </h1>

            <p class="mt-2 text-gray-600">
                Revisá tus productos antes de finalizar la compra.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @php
            $items = $cart?->items ?? collect();
            $total = $items->sum(fn ($item) => $item->quantity * $item->unit_price);
            $totalUnits = $items->sum('quantity');
        @endphp

        @if ($items->isNotEmpty())

            <div class="grid gap-8 lg:grid-cols-[1fr_360px]">

                <div class="space-y-5">

                    @foreach ($items as $item)

                        <article class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                            <div class="grid gap-5 p-5 sm:grid-cols-[140px_1fr]">

                                <div class="flex aspect-square items-center justify-center overflow-hidden rounded-xl bg-gray-100">

                                    @if ($item->product->image)

                                        <img
                                            src="{{ asset('storage/' . $item->product->image) }}"
                                            alt="{{ $item->product->brand?->name }} {{ $item->product->model }}"
                                            class="h-24 w-24 object-contain transition duration-300 hover:scale-110"
                                        >

                                    @else

                                        <span class="text-sm text-gray-400">
                                            Sin imagen
                                        </span>

                                    @endif

                                </div>

                                <div class="flex min-w-0 flex-col justify-between gap-5">

                                    <div class="flex flex-col justify-between gap-4 sm:flex-row">

                                        <div>
                                            <p class="text-xs uppercase tracking-wide text-gray-400">
                                                {{ $item->product->brand?->name ?? 'Sin marca' }}
                                            </p>

                                            <h2 class="mt-1 text-xl font-bold text-gray-900">
                                                {{ $item->product->model }}
                                            </h2>

                                                <div class="text-sm text-gray-500 mt-1">
                                                @if($item->product->capacity)
                                                    {{ $item->product->capacity }}
                                                @endif

                                                @if($item->product->color)
                                                    • {{ $item->product->color }}
                                                @endif
                                                </div>

                                            <p class="mt-2 text-sm text-gray-500">
                                                Precio unitario:
                                                <span class="font-semibold text-gray-700">
                                                    ${{ number_format($item->unit_price, 0, ',', '.') }}
                                                </span>
                                            </p>

                                                @if($item->product->capacity || $item->product->color)
                                                <p class="mt-2 text-sm text-gray-500">
                                                    {{ $item->product->capacity }}

                                                    @if($item->product->color)
                                                        • {{ $item->product->color }}
                                                    @endif
                                                </p>
                                                @endif

                                            <p class="mt-1 text-sm text-gray-500">
                                                Stock disponible: {{ $item->product->stock }}
                                            </p>
                                        </div>

                                        <div class="text-left sm:text-right">
                                            <p class="text-sm text-gray-500">
                                                Subtotal
                                            </p>

                                            <p class="mt-1 text-2xl font-black text-indigo-600">
                                                ${{ number_format($item->quantity * $item->unit_price, 0, ',', '.') }}
                                            </p>
                                        </div>

                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-4">

                                        <div class="inline-flex items-center rounded-xl border border-gray-200">

                                            <form
                                                method="POST"
                                                action="{{ route('store.cart.decrease', $item) }}"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="flex h-10 w-10 items-center justify-center rounded-l-xl text-xl font-bold text-gray-700 transition hover:bg-gray-100"
                                                    aria-label="Disminuir cantidad"
                                                >
                                                    −
                                                </button>
                                            </form>

                                            <span class="flex h-10 min-w-12 items-center justify-center border-x border-gray-200 px-3 font-bold">
                                                {{ $item->quantity }}
                                            </span>

                                            <form
                                                method="POST"
                                                action="{{ route('store.cart.increase', $item) }}"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="flex h-10 w-10 items-center justify-center rounded-r-xl text-xl font-bold text-gray-700 transition hover:bg-gray-100"
                                                    aria-label="Aumentar cantidad"
                                                >
                                                    +
                                                </button>
                                            </form>

                                        </div>

                                        <form
                                            method="POST"
                                            action="{{ route('store.cart.remove', $item) }}"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="font-semibold text-red-600 transition hover:text-red-700"
                                            >
                                                🗑 Eliminar
                                            </button>
                                        </form>

                                    </div>

                                </div>

                            </div>

                        </article>

                    @endforeach

                    <form
                        method="POST"
                        action="{{ route('store.cart.clear') }}"
                        onsubmit="return confirm('¿Seguro que querés vaciar todo el carrito?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="rounded-xl border border-red-200 px-5 py-3 font-semibold text-red-600 transition hover:bg-red-50"
                        >
                            Vaciar carrito
                        </button>
                    </form>

                </div>

                <aside class="h-fit rounded-2xl border border-gray-200 bg-white p-6 shadow-sm lg:sticky lg:top-28">

                    <h2 class="text-2xl font-black text-gray-900">
                        Resumen
                    </h2>

                    <div class="mt-6 space-y-4 border-b border-gray-200 pb-6">

                        <div class="flex justify-between gap-4 text-gray-600">
                            <span>Unidades</span>
                            <span class="font-semibold text-gray-900">
                                {{ $totalUnits }}
                            </span>
                        </div>

                        <div class="flex justify-between gap-4 text-gray-600">
                            <span>🚚 Envío</span>
                            <span class="font-semibold text-green-600">
                                gratis
                            </span>
                        </div>

                    </div>

                    <div class="mt-6 flex items-end justify-between gap-4">
                        <span class="text-lg font-bold text-gray-900">
                            Total
                        </span>

                        <span class="text-3xl font-black text-indigo-600">
                            ${{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                        <form action="{{ route('store.checkout') }}" method="POST">
                            @foreach (['street' => 'Dirección', 'city' => 'Localidad', 'postal_code' => 'Código postal'] as $field => $label)
                                <label class="mt-3 block text-sm" for="{{ $field }}">{{ $label }}</label>
                                <input class="w-full rounded-lg border-gray-300" id="{{ $field }}" name="{{ $field }}"
                                       value="{{ old($field, auth('client')->user()?->{['street' => 'address'][$field] ?? $field}) }}"
                                       maxlength="{{ $field === 'postal_code' ? 20 : 255 }}" required>
                                @error($field) <p role="alert" class="text-sm text-red-700">{{ $message }}</p> @enderror
                            @endforeach
                            @csrf

                            <button
                                class="w-full rounded-xl bg-indigo-600 py-3 font-semibold text-white transition hover:bg-indigo-700">
                                Finalizar compra →
                            </button>
                        </form>

                    <a
                        href="{{ route('store.catalog') }}"
                        class="mt-4 block text-center font-semibold text-indigo-600 hover:text-indigo-700"
                    >
                        Seguir comprando
                    </a>

                    <p class="mt-5 text-center text-xs text-gray-400">
                        El stock se descontará cuando confirmes la compra.
                    </p>

                </aside>

            </div>

        @else

            <div class="rounded-3xl border border-gray-200 bg-white px-6 py-16 text-center shadow-sm">

                <div class="text-6xl">
                    🛒
                </div>

                <h2 class="mt-6 text-2xl font-black text-gray-900">
                    Tu carrito está vacío
                </h2>

                <p class="mx-auto mt-3 max-w-md text-gray-500">
                    Explorá el catálogo y agregá los productos que más te gusten.
                </p>

                <a
                    href="{{ route('store.catalog') }}"
                    class="mt-8 inline-block rounded-xl bg-indigo-600 px-7 py-3 font-bold text-white transition hover:bg-indigo-700"
                >
                    Ver catálogo
                </a>

            </div>

        @endif

    </div>

</section>

@endsection