<x-app-layout>

    <div class="py-6">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-5">
                <a
                    href="{{ route('catalog.index') }}"
                    class="text-indigo-600 hover:text-indigo-800 font-semibold"
                >
                    ← Volver al catálogo
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                <div class="grid grid-cols-1 md:grid-cols-2">

                    <div class="bg-gray-100 flex items-center justify-center min-h-96 p-8">

                        <div class="text-center">

                            <div class="text-8xl mb-4">
                                📱
                            </div>

                            <p class="text-gray-500">
                                Imagen del producto
                            </p>

                        </div>

                    </div>

                    <div class="p-8">

                        <p class="text-indigo-600 font-semibold">
                            {{ $product->brand->name }}
                        </p>

                        <h1 class="text-3xl font-bold text-gray-900 mt-2">
                            {{ $product->model }}
                        </h1>

                        <p class="text-sm text-gray-500 mt-2">
                            Categoría: {{ $product->category->name }}
                        </p>

                        <div class="border-t border-gray-200 my-6"></div>

                        <div class="space-y-3 text-gray-700">

                            <p>
                                <span class="font-semibold">Capacidad:</span>
                                {{ $product->capacity ?? 'No especificada' }}
                            </p>

                            <p>
                                <span class="font-semibold">Color:</span>
                                {{ $product->color ?? 'No especificado' }}
                            </p>

                            <p>
                                <span class="font-semibold">Descripción:</span>
                                {{ $product->description ?? 'Sin descripción disponible.' }}
                            </p>

                        </div>

                        <div class="border-t border-gray-200 my-6"></div>

                        <p class="text-3xl font-bold text-green-600">
                            $ {{ number_format($product->sale_price, 2, ',', '.') }}
                        </p>

                        <div class="mt-4">

                            @if($product->stock > 5)

                                <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700">
                                    Stock disponible: {{ $product->stock }}
                                </span>

                            @else

                                <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-orange-100 text-orange-700">
                                    Últimas {{ $product->stock }} unidades
                                </span>

                            @endif

                        </div>

                        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-3">

                            <button
                                type="button"
                                class="px-5 py-3 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700"
                            >
                                Agregar al carrito
                            </button>

                            <button
                                type="button"
                                class="px-5 py-3 border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50"
                            >
                                Agregar a favoritos
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>