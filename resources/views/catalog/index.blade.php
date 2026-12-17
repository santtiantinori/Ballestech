<x-app-layout>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                @if(session('success'))
            <div class="mb-4 rounded-lg border border-green-400 bg-green-100 px-4 py-3 text-green-700">
                {{ session('success') }}
            </div>
                @endif

              @if(session('error'))
            <div class="mb-4 rounded-lg border border-red-400 bg-red-100 px-4 py-3 text-red-700">
                {{ session('error') }}
            </div>
               @endif

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900">
                    Catálogo de productos
                </h2>

                <p class="text-gray-600 mt-1">
                    Encontrá el celular ideal para vos.
                </p>
            </div>

            <form method="GET" action="{{ route('catalog.index') }}" class="mb-6">

                <div class="grid grid-cols-1 gap-3 md:grid-cols-4">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Buscar por modelo, marca, categoría o color..."
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    <select
                        name="brand"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Todas las marcas</option>

                        @foreach($brands as $brand)
                            <option
                                value="{{ $brand->id }}"
                                @selected(request('brand') == $brand->id)
                            >
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>

                    <select
                        name="category"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Todas las categorías</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(request('category') == $category->id)
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="flex gap-2">

                        <button
                            type="submit"
                            class="w-full rounded-lg bg-indigo-600 px-5 py-2 font-semibold text-white hover:bg-indigo-700"
                        >
                            Filtrar
                        </button>

                        <a
                            href="{{ route('catalog.index') }}"
                            class="flex items-center justify-center rounded-lg bg-gray-500 px-5 py-2 font-semibold text-white hover:bg-gray-600"
                        >
                            Limpiar
                        </a>

                    </div>

                </div>

            </form>

            @if($products->count())

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    @foreach($products as $product)

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                            <div class="p-6">

                                <p class="text-sm font-semibold text-indigo-600">
                                    {{ $product->brand->name }}
                                </p>

                                <h3 class="text-xl font-bold text-gray-900 mt-1">
                                    {{ $product->model }}
                                </h3>

                                <div class="mt-3 text-sm text-gray-600 space-y-1">
                                    <p>
                                        Capacidad: {{ $product->capacity ?? 'No especificada' }}
                                    </p>

                                    <p>
                                        Color: {{ $product->color ?? 'No especificado' }}
                                    </p>

                                    <p>
                                        Categoría: {{ $product->category->name }}
                                    </p>
                                </div>

                                <div class="border-t border-gray-200 my-5"></div>

                                <p class="text-2xl font-bold text-green-600">
                                    $ {{ number_format($product->sale_price, 2, ',', '.') }}
                                </p>

                                @if($product->stock <= 0)

                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-sm font-semibold text-red-700">
                                        ❌ Sin stock
                                    </span>

                                @elseif($product->stock <= 5)

                                    <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-700">
                                        ⚠️ Últimas {{ $product->stock }} unidades
                                    </span>

                                @else

                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-700">
                                        ✅ Disponible ({{ $product->stock }})
                                    </span>

                                @endif

                                <div class="mt-3">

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

                                <div class="mt-5 grid grid-cols-2 gap-2">

                                    <a
                                        href="{{ route('catalog.show', $product) }}"
                                        class="text-center px-4 py-2 border border-indigo-600 text-indigo-600 rounded-lg font-semibold hover:bg-indigo-50"
                                    >
                                        Ver detalle
                                    </a>

                                    @if($product->stock > 0)

                                    <form action="{{ route('cart.add', $product) }}" method="POST">
                                        @csrf

                                        <button
                                            type="submit"
                                            class="w-full px-4 py-2 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700"
                                        >
                                            🛒 Agregar
                                        </button>
                                    </form>

                                    @else

                                    <button
                                        type="button"
                                        disabled
                                        class="w-full px-4 py-2 bg-gray-400 text-white rounded-lg font-semibold cursor-not-allowed"
                                    >
                                        Sin stock
                                    </button>

                                    @endif

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="mt-6">
                    {{ $products->links() }}
                </div>

            @else

                <div class="bg-yellow-100 text-yellow-800 rounded-lg p-4">
                    No se encontraron productos.
                </div>

            @endif

        </div>
    </div>

</x-app-layout>