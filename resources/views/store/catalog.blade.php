@extends('store.layouts.app')

@section('title', 'Catálogo | BallesTech')

@section('content')

{{-- Toast de favoritos --}}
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
                Catálogo
            </h1>

            <p class="mt-2 text-gray-600">
                Encontrá el producto ideal para vos.
            </p>

        </div>

            <form
                method="GET"
                action="{{ route('store.catalog') }}"
                class="mb-8 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm"
                >

                <div class="grid gap-4 lg:grid-cols-[1fr_220px_220px_220px_auto_auto] lg:items-end">

                    {{-- Ordenar --}}
                    <div>
                        <label
                            for="sort"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Ordenar por
                        </label>

                        <select
                            id="sort"
                            name="sort"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="latest" @selected(request('sort', 'latest') === 'latest')>
                                Más recientes
                            </option>

                            <option value="price_asc" @selected(request('sort') === 'price_asc')>
                                Menor precio
                            </option>

                            <option value="price_desc" @selected(request('sort') === 'price_desc')>
                                Mayor precio
                            </option>
                        </select>
                    </div>

                    {{-- Buscar --}}
                    <div>
                        <label
                            for="search"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Buscar
                        </label>

                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Modelo, marca, categoría, color..."
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    {{-- Categoría --}}
                    <div>
                        <label
                            for="category"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Categoría
                        </label>

                        <select
                            id="category"
                            name="category"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">Todas</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(request('category') == $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Marca --}}
                    <div>
                        <label
                            for="brand"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Marca
                        </label>

                        <select
                            id="brand"
                            name="brand"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">Todas</option>

                            @foreach($brands as $brand)
                                <option
                                    value="{{ $brand->id }}"
                                    @selected(request('brand') == $brand->id)
                                >
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Buscar --}}
                    <button
                        type="submit"
                        class="rounded-xl bg-indigo-600 px-6 py-3 font-bold text-white transition hover:bg-indigo-700"
                    >
                        🔍 Buscar
                    </button>

                    {{-- Limpiar --}}
                    <a
                        href="{{ route('store.catalog') }}"
                        class="rounded-xl border border-gray-300 px-6 py-3 text-center font-bold text-gray-700 transition hover:bg-gray-100"
                    >
                        Limpiar
                    </a>

                </div>

            </form>

        {{-- Mensaje de éxito --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Mensaje de error --}}
        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($products->count())

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                @foreach ($products as $product)

                    <div
                        class="group relative overflow-hidden rounded-3xl border border-gray-200 bg-white
                               shadow-sm transition-all duration-300
                               hover:-translate-y-2 hover:border-indigo-500 hover:shadow-2xl"
                    >

                        {{-- Estado actual del favorito --}}
                        @php
                            $isFavorite = auth('client')->check()
                                ? auth('client')->user()->favoriteProducts->contains($product->id)
                                : false;
                        @endphp

                        {{-- Botón favorito --}}
                        <button
                            type="button"
                            class="favorite-btn absolute right-4 top-4 z-10 flex h-11 w-11
                                   items-center justify-center rounded-full bg-white text-2xl
                                   shadow-md transition-all duration-300
                                   hover:scale-125 hover:shadow-lg
                                   active:scale-95"
                            data-product-id="{{ $product->id }}"
                            data-favorite="{{ $isFavorite ? '1' : '0' }}"
                            aria-label="{{ $isFavorite ? 'Quitar de favoritos' : 'Agregar a favoritos' }}"
                            title="{{ $isFavorite ? 'Quitar de favoritos' : 'Agregar a favoritos' }}"
                        >
                            <span class="favorite-icon transition-transform duration-300">
                                {{ $isFavorite ? '❤️' : '🤍' }}
                            </span>
                        </button>

                        {{-- Imagen --}}
                        <div class="flex aspect-square w-full items-center justify-center overflow-hidden bg-gray-50">

                            @if ($product->image)

                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->brand?->name }} {{ $product->model }}"
                                    class="h-full w-full object-contain p-4 sm:p-5"
                                >

                            @else

                                <span class="text-sm text-gray-400">Sin imagen</span>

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

                            {{-- Envío --}}
                            <p class="mt-2 text-sm font-semibold text-green-600">
                                ✔ Envío gratis a todo el país
                            </p>

                            {{-- Precio --}}
                            <p class="mt-3 text-2xl font-black text-indigo-600">
                                ${{ number_format($product->sale_price, 0, ',', '.') }}
                            </p>

                            {{-- Stock --}}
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

                            {{-- Ver detalle --}}
                            <a
                                href="{{ route('store.product.show', $product) }}"
                                class="mt-4 block w-full rounded-xl border border-indigo-600 py-3
                                       text-center font-semibold text-indigo-600 transition
                                       hover:bg-indigo-50"
                            >
                                Ver detalle
                            </a>

                            {{-- Agregar al carrito --}}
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

            {{-- Paginación --}}
            <div class="mt-8">
                {{ $products->links() }}
            </div>

        @else

            <div class="rounded-xl border border-gray-200 bg-white p-10 text-center">

                <h2 class="text-xl font-bold text-gray-900">
                    No hay productos disponibles.
                </h2>

            </div>

        @endif

    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const toast = document.getElementById('favorite-toast');

    let toastTimer = null;

    function showFavoriteToast(message) {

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


    document.querySelectorAll('.favorite-btn').forEach(function (button) {

        button.addEventListener('click', async function () {

            const productId = this.dataset.productId;
            const wasFavorite = this.dataset.favorite === '1';

            const icon = this.querySelector('.favorite-icon');

            /*
             * Evita hacer doble clic mientras se procesa.
             */
            if (this.dataset.loading === '1') {
                return;
            }

            this.dataset.loading = '1';


            try {

                const response = await fetch(
                    `/tienda/favoritos/${productId}`,
                    {
                        method: wasFavorite ? 'DELETE' : 'POST',

                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }
                );


                /*
                 * Cliente no autenticado.
                 */
                if (response.status === 401) {

                    window.location.href = '{{ route('store.login') }}';

                    return;
                }


                /*
                 * Cualquier otro error HTTP.
                 */
                if (!response.ok) {

                    console.error(
                        'Error HTTP al actualizar favorito:',
                        response.status
                    );

                    showFavoriteToast(
                        '⚠ No se pudo actualizar el favorito'
                    );

                    return;
                }


                /*
                 * Si llegó hasta acá, Laravel procesó correctamente
                 * agregar/quitar favorito.
                 *
                 * Usamos el estado inverso al anterior para actualizar
                 * inmediatamente la interfaz.
                 */
                const newFavoriteState = !wasFavorite;

                this.dataset.favorite =
                    newFavoriteState ? '1' : '0';


                /*
                 * Cambiar corazón.
                 */
                if (icon) {

                    icon.textContent =
                        newFavoriteState ? '❤️' : '🤍';

                    /*
                     * Pequeña animación al hacer clic.
                     */
                    icon.classList.add('scale-125');

                    setTimeout(() => {
                        icon.classList.remove('scale-125');
                    }, 200);
                }


                /*
                 * Actualizar accesibilidad.
                 */
                this.setAttribute(
                    'aria-label',
                    newFavoriteState
                        ? 'Quitar de favoritos'
                        : 'Agregar a favoritos'
                );

                this.setAttribute(
                    'title',
                    newFavoriteState
                        ? 'Quitar de favoritos'
                        : 'Agregar a favoritos'
                );


                /*
                 * Mostrar confirmación.
                 */
                showFavoriteToast(
                    newFavoriteState
                        ? '❤️ Producto agregado a favoritos'
                        : '🤍 Producto eliminado de favoritos'
                );


            } catch (error) {

                console.error(
                    'Error de favoritos:',
                    error
                );

                showFavoriteToast(
                    '⚠ No se pudo actualizar el favorito'
                );

            } finally {

                this.dataset.loading = '0';

            }

        });

    });

});
</script>

@endsection
