@extends('store.layouts.app')

@section('title', $product->model . ' | BallesTech')

@section('content')

<section class="px-4 py-12 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl">

        <div class="rounded-3xl border border-gray-200 bg-white p-8 shadow-sm">

            <div class="grid gap-10 lg:grid-cols-2 lg:items-center">

                <div class="overflow-hidden rounded-3xl bg-gray-100">

                    @if ($product->image)

                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->model }}"
                            class="h-full w-full object-cover"
                        >

                    @else

                        <div class="flex min-h-[500px] items-center justify-center text-gray-400">
                            Sin imagen
                        </div>

                    @endif

                </div>

                <div>

                    <p class="text-sm font-bold uppercase tracking-wider text-indigo-600">
                        {{ $product->brand?->name ?? 'Sin marca' }}
                    </p>

                    <h1 class="mt-3 text-4xl font-black text-gray-900">
                        {{ $product->model }}
                    </h1>

                    @include('store.partials.rating', ['ratedProduct' => $product])

                    <p class="mt-6 text-4xl font-black text-indigo-600">
                        ${{ number_format($product->sale_price, 0, ',', '.') }}
                    </p>

                    <p class="mt-3 text-sm font-semibold text-green-600">
                        ✔ Envío gratis a todo el país
                    </p>

                    <div class="mt-6 space-y-3 rounded-2xl bg-gray-50 p-5">

                        <p>
                            <span class="font-bold text-gray-900">Stock:</span>
                            {{ $product->stock }}
                        </p>

                        <p>
                            <span class="font-bold text-gray-900">Color:</span>
                            {{ $product->color ?: 'No especificado' }}
                        </p>

                        <p>
                            <span class="font-bold text-gray-900">Capacidad:</span>
                            {{ $product->capacity ?: 'No especificada' }}
                        </p>

                        <p>
                            <span class="font-bold text-gray-900">Categoría:</span>
                            {{ $product->category?->name ?? 'Sin categoría' }}
                        </p>

                    </div>

                    @if ($product->description)

                        <div class="mt-6">

                            <h2 class="text-lg font-black text-gray-900">
                                Descripción
                            </h2>

                            <p class="mt-2 leading-7 text-gray-600">
                                {{ $product->description }}
                            </p>

                        </div>

                    @endif

                    <form
                        action="{{ route('store.cart.add', $product) }}"
                        method="POST"
                        class="mt-8"
                    >
                        @csrf

                        <button
                            type="submit"
                            @disabled($product->stock <= 0)
                            class="w-full rounded-xl py-4 text-lg font-bold text-white transition
                                {{ $product->stock > 0
                                    ? 'bg-indigo-600 hover:bg-indigo-700'
                                    : 'cursor-not-allowed bg-gray-400' }}"
                        >
                            {{ $product->stock > 0 ? 'Agregar al carrito' : 'Sin stock' }}
                        </button>

                    </form>

                    @if (session('success'))
                        <p role="status" class="mt-4 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-green-700">
                            {{ session('success') }}
                        </p>
                    @endif

                    @if (session('error'))
                        <p role="alert" class="mt-4 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-red-700">
                            {{ session('error') }}
                        </p>
                    @endif

                </div>

            </div>

        </div>

    </div>

</section>

            @if($relatedProducts->count())
                <div class="mx-auto mt-12 max-w-7xl px-4 sm:px-6 lg:px-8">

                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">
                            También te puede interesar
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Otros productos que podrían gustarte.
                        </p>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

                        @foreach($relatedProducts as $related)

                            <div class="group overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-2 hover:border-indigo-500 hover:shadow-xl">

                                <a href="{{ route('store.product.show', $related) }}">

                                    <div class="flex h-56 items-center justify-center overflow-hidden bg-gray-50">

                                        @if($related->image)

                                            <img
                                                src="{{ asset('storage/' . $related->image) }}"
                                                alt="{{ $related->model }}"
                                                class="h-full w-full object-contain p-4 transition-transform duration-500 hover:scale-110"
                                            >

                                        @else

                                            <span class="text-sm text-gray-400">
                                                Sin imagen
                                            </span>

                                        @endif

                                    </div>

                                    <div class="p-5">

                                        <p class="text-xs font-semibold uppercase text-indigo-600">
                                            {{ $related->brand->name }}
                                        </p>

                                        <h3 class="mt-2 text-lg font-bold text-gray-900">
                                            {{ $related->model }}
                                        </h3>

                                        @include('store.partials.rating', ['ratedProduct' => $related])

                                        <p class="mt-4 text-2xl font-bold text-indigo-600">
                                            ${{ number_format($related->sale_price, 0, ',', '.') }}
                                        </p>

                                        @if($related->stock > 0)

                                            <span class="mt-3 inline-block rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                                ✓ En stock
                                            </span>

                                        @else

                                            <span class="mt-3 inline-block rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                                Sin stock
                                            </span>

                                        @endif

                                    </div>

                                </a>

                            </div>

                        @endforeach

                    </div>

                </div>
            @endif

    @include('store.partials.reviews')
@endsection
