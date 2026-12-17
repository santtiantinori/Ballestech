@extends('store.layouts.app')

@section('title', 'Mis favoritos | BallesTech')

@section('content')

<div
    id="favorite-toast"
    class="pointer-events-none fixed right-6 top-24 z-50 translate-y-[-10px] opacity-0
           rounded-xl bg-gray-900 px-5 py-3 font-semibold text-white shadow-xl
           transition-all duration-300"
>
</div>

<section class="px-4 py-10 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl">

        <div class="mb-8">

            <h1 class="text-4xl font-black text-gray-900">
                ❤️ Mis favoritos
            </h1>

            <p class="mt-2 text-gray-600">
                Todos los productos que guardaste para más tarde.
            </p>

        </div>

        @if ($products->count())

            <div
                id="favorites-grid"
                class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
            >

                @foreach ($products as $product)

                    <div
                        class="favorite-card group relative overflow-hidden rounded-3xl border border-gray-200
                               bg-white shadow-sm transition-all duration-300
                               hover:-translate-y-2 hover:border-indigo-500 hover:shadow-2xl"
                        data-product-id="{{ $product->id }}"
                    >

                        {{-- Quitar favorito --}}
                        <button
                            type="button"
                            class="remove-favorite-btn absolute right-4 top-4 z-10 flex h-11 w-11
                                   items-center justify-center rounded-full bg-white text-2xl shadow-md
                                   transition-all duration-300 hover:scale-125 hover:shadow-lg active:scale-95"
                            data-product-id="{{ $product->id }}"
                            aria-label="Quitar de favoritos"
                            title="Quitar de favoritos"
                        >
                            ❤️
                        </button>

                        {{-- Imagen --}}
                        <div class="flex aspect-square items-center justify-center overflow-hidden bg-gray-100">

                            @if ($product->image)

                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->brand?->name }} {{ $product->model }}"
                                    class="h-full w-full object-cover transition duration-500 hover:scale-110"
                                >

                            @else

                                <div class="flex h-72 w-full items-center justify-center bg-gray-100 text-gray-400">
                                    Sin imagen
                                </div>

                            @endif

                        </div>

                        {{-- Información --}}
                        <div class="p-5">

                            <p class="text-xs uppercase tracking-wide text-gray-400">
                                {{ $product->brand?->name ?? 'Sin marca' }}
                            </p>

                            <h3 class="mt-1 text-lg font-bold text-gray-900">
                                {{ $product->model }}
                            </h3>

                            @include('store.partials.rating', ['ratedProduct' => $product])

                            <p class="mt-2 text-sm font-semibold text-green-600">
                                ✔ Envío gratis a todo el país
                            </p>

                            <p class="mt-3 text-2xl font-black text-indigo-600">
                                ${{ number_format($product->sale_price, 0, ',', '.') }}
                            </p>

                            <div class="mt-3">

                                @if ($product->stock > 5)

                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">
                                        ✔ En stock
                                    </span>

                                @elseif ($product->stock > 0)

                                    <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-bold text-yellow-700">
                                        ⚠ Últimas unidades
                                    </span>

                                @else

                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                                        ✖ Sin stock
                                    </span>

                                @endif

                            </div>

                            <a
                                href="{{ route('store.product.show', $product) }}"
                                class="mt-4 block w-full rounded-xl border border-indigo-600 py-3
                                       text-center font-semibold text-indigo-600 transition hover:bg-indigo-50"
                            >
                                Ver detalle
                            </a>

                            <form
                                action="{{ route('store.cart.add', $product) }}"
                                method="POST"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    @disabled($product->stock <= 0)
                                    class="mt-3 w-full rounded-xl py-3 font-semibold text-white transition
                                        {{ $product->stock > 0
                                            ? 'bg-indigo-600 hover:bg-indigo-700'
                                            : 'cursor-not-allowed bg-gray-400' }}"
                                >
                                    {{ $product->stock > 0 ? 'Agregar al carrito' : 'Sin stock' }}
                                </button>

                            </form>

                        </div>

                    </div>

                @endforeach

            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>

        @else

            <div
                id="empty-favorites"
                class="rounded-3xl border border-gray-200 bg-white px-6 py-16 text-center shadow-sm"
            >

                <div class="text-6xl">
                    🤍
                </div>

                <h2 class="mt-6 text-2xl font-black text-gray-900">
                    Todavía no tenés favoritos
                </h2>

                <p class="mx-auto mt-3 max-w-md text-gray-500">
                    Explorá el catálogo y guardá los productos que más te gusten.
                </p>

                <a
                    href="{{ route('store.catalog') }}"
                    class="mt-8 inline-block rounded-xl bg-indigo-600 px-7 py-3 font-bold
                           text-white transition hover:bg-indigo-700"
                >
                    Explorar catálogo
                </a>

            </div>

        @endif

    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const toast = document.getElementById('favorite-toast');

    let toastTimer = null;

    function showToast(message) {

        if (!toast) {
            return;
        }

        if (toastTimer) {
            clearTimeout(toastTimer);
        }

        toast.textContent = message;

        toast.classList.remove(
            'opacity-0',
            'translate-y-[-10px]'
        );

        toast.classList.add(
            'opacity-100',
            'translate-y-0'
        );

        toastTimer = setTimeout(() => {

            toast.classList.remove(
                'opacity-100',
                'translate-y-0'
            );

            toast.classList.add(
                'opacity-0',
                'translate-y-[-10px]'
            );

        }, 2500);
    }


    document.querySelectorAll('.remove-favorite-btn').forEach(function (button) {

        button.addEventListener('click', async function () {

            const productId = this.dataset.productId;

            const card = document.querySelector(
                `.favorite-card[data-product-id="${productId}"]`
            );

            if (this.dataset.loading === '1') {
                return;
            }

            this.dataset.loading = '1';

            try {

                const response = await fetch(
                    `/tienda/favoritos/${productId}`,
                    {
                        method: 'DELETE',

                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }
                );

                if (response.status === 401) {
                    window.location.href = '{{ route('store.login') }}';
                    return;
                }

                if (!response.ok) {
                    showToast('⚠ No se pudo quitar el favorito');
                    return;
                }

                showToast('🤍 Producto eliminado de favoritos');

                if (card) {

                    card.classList.add(
                        'opacity-0',
                        'scale-95',
                        '-translate-y-2'
                    );

                    setTimeout(() => {

                        card.remove();

                        const remainingCards =
                            document.querySelectorAll('.favorite-card');

                        if (remainingCards.length === 0) {
                            window.location.reload();
                        }

                    }, 300);

                }

            } catch (error) {

                console.error(error);

                showToast(
                    '⚠ No se pudo quitar el favorito'
                );

            } finally {

                this.dataset.loading = '0';

            }

        });

    });

});
</script>

@endsection