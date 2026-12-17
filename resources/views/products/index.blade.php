<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Productos
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Administración del catálogo de BallesTech
                </p>
            </div>

            <a href="{{ route('products.create') }}"
               class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                + Nuevo producto
            </a>

        </div>
    </x-slot>

    <div class="py-12">

        {{-- Buscador --}}
        <div class="mx-auto mb-6 max-w-[1600px] px-4 sm:px-6 lg:px-8">

            <form action="{{ route('products.index') }}"
                  method="GET"
                  class="flex flex-col gap-3 rounded-xl bg-white p-4 shadow-sm sm:flex-row">

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Buscar por modelo, marca, categoría, capacidad, color o IMEI..."
                       class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    Buscar
                </button>

                @if (request('search'))
                    <a href="{{ route('products.index') }}"
                       class="rounded-lg border border-gray-300 px-5 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Limpiar
                    </a>
                @endif

            </form>

        </div>

        {{-- Mensaje de éxito --}}
        @if (session('success'))
            <div class="mx-auto mb-6 max-w-[1600px] px-4 sm:px-6 lg:px-8">

                <div class="rounded-lg border border-green-200 bg-green-100 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </div>

            </div>
        @endif

        <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Listado de productos
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Desde acá podés crear, editar y eliminar productos.
                    </p>

                </div>

                @if ($products->isEmpty())

                    <div class="px-6 py-16 text-center">

                        <p class="text-lg font-medium text-gray-700">
                            No se encontraron productos.
                        </p>

                        <p class="mt-2 text-sm text-gray-500">
                            @if (request('search'))
                                Probá con otra búsqueda o limpiá el filtro.
                            @else
                                Creá el primer producto para comenzar.
                            @endif
                        </p>

                        @if (request('search'))

                            <a href="{{ route('products.index') }}"
                               class="mt-6 inline-block rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                Limpiar búsqueda
                            </a>

                        @else

                            <a href="{{ route('products.create') }}"
                               class="mt-6 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                                Crear primer producto
                            </a>

                        @endif

                    </div>

                @else

                    <div class="overflow-x-auto">

                        <table class="w-full table-auto divide-y divide-gray-200">

                            <thead class="bg-gray-50">

                                <tr>

                                    <th class="w-16 px-3 py-3 text-center text-xs font-semibold uppercase text-gray-500">
                                        ID
                                    </th>

                                    <th class="w-32 px-3 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Categoría
                                    </th>

                                    <th class="w-32 px-3 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Marca
                                    </th>

                                    <th class="min-w-60 px-3 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Modelo
                                    </th>

                                    <th class="whitespace-nowrap px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Stock
                                    </th>

                                    <th class="whitespace-nowrap px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Compra
                                    </th>

                                    <th class="whitespace-nowrap px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Venta
                                    </th>

                                    <th class="whitespace-nowrap px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Ganancia
                                    </th>

                                    <th class="whitespace-nowrap px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Estado
                                    </th>

                                    <th class="whitespace-nowrap px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500">
                                        Acciones
                                    </th>

                                </tr>

                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white">

                                @foreach ($products as $product)

                                    @php
                                        $profit = $product->sale_price - $product->purchase_price;
                                    @endphp

                                    <tr class="hover:bg-gray-50">

                                        <td class="w-16 px-3 py-3 text-center text-sm text-gray-500">
                                            {{ $product->id }}
                                        </td>

                                        <td class="w-32 px-3 py-3 text-left text-sm text-gray-700">
                                            {{ $product->category->name }}
                                        </td>

                                        <td class="w-32 px-3 py-3 text-left text-sm text-gray-700">
                                            {{ $product->brand->name }}
                                        </td>

                                        <td class="px-3 py-3">
                                            <div class="flex min-w-0 items-center gap-3">

                                                @if($product->image)
                                                    <img
                                                        src="{{ asset('storage/' . $product->image) }}"
                                                        alt="{{ $product->model }}"
                                                        class="h-12 w-12 shrink-0 rounded-lg border border-gray-200 object-contain"
                                                    >
                                                @else
                                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-xs text-gray-400">
                                                        Sin foto
                                                    </div>
                                                @endif

                                                <div class="min-w-0">
                                                    <div class="break-words font-medium text-gray-900">
                                                        {{ $product->model }}
                                                    </div>

                                                    <div class="break-words text-sm text-gray-500">
                                                        {{ $product->capacity ?? 'Sin capacidad' }}
                                                        ·
                                                        {{ $product->color ?? 'Sin color' }}
                                                    </div>
                                                </div>

                                            </div>
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-3">

                                            @if ($product->stock > 5)

                                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                                    {{ $product->stock }} unidades
                                                </span>

                                            @elseif ($product->stock > 0)

                                                <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                                                    Stock bajo: {{ $product->stock }}
                                                </span>

                                            @else

                                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                                    Sin stock
                                                </span>

                                            @endif

                                        </td>

                                        <td class="whitespace-nowrap px-3 py-3 text-sm text-gray-700">
                                            ${{ number_format($product->purchase_price, 2, ',', '.') }}
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-3 text-sm font-semibold text-gray-900">
                                            ${{ number_format($product->sale_price, 2, ',', '.') }}
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-3">

                                            <span class="font-semibold {{ $profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                                ${{ number_format($profit, 2, ',', '.') }}
                                            </span>

                                        </td>

                                        <td class="whitespace-nowrap px-3 py-3">

                                            @if ($product->is_active)

                                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                                    Activo
                                                </span>

                                            @else

                                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                                    Inactivo
                                                </span>

                                            @endif

                                        </td>

                                            <td class="whitespace-nowrap px-3 py-3 text-right">

                                                <div class="flex justify-end items-center gap-2">

                                                    <a
                                                        href="{{ route('products.edit', $product) }}"
                                                        class="text-sm font-semibold text-indigo-600 hover:text-indigo-800"
                                                    >
                                                        Editar
                                                    </a>

                                                    <form
                                                        action="{{ route('products.destroy', $product) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('¿Seguro que querés eliminar este producto?')"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="text-sm font-semibold text-red-600 hover:text-red-800"
                                                        >
                                                            Eliminar
                                                        </button>

                                                    </form>

                                                </div>

                                            </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    @if ($products->hasPages())

                        <div class="border-t border-gray-200 px-3 py-3">
                            {{ $products->links() }}
                        </div>

                    @endif

                @endif

            </div>

        </div>

    </div>

</x-app-layout>
