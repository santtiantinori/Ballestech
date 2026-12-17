<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Editar producto
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Modificá los datos del producto seleccionado.
            </p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                <form action="{{ route('products.update', $product) }}"
                      method="POST"
                      class="space-y-6 p-6"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                        <div>
                            <label for="category_id"
                                   class="block text-sm font-medium text-gray-700">
                                Categoría
                            </label>

                            <select name="category_id"
                                    id="category_id"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Seleccionar categoría</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            @include('products.additional-categories', [
                                'selectedCategories' => $product->categories->where('id', '!=', $product->category_id)->modelKeys(),
                            ])
                            @error('category_id')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="brand_id"
                                   class="block text-sm font-medium text-gray-700">
                                Marca
                            </label>

                            <select name="brand_id"
                                    id="brand_id"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Seleccionar marca</option>

                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}"
                                        {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('brand_id')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="model"
                                   class="block text-sm font-medium text-gray-700">
                                Modelo
                            </label>

                            <input type="text"
                                   name="model"
                                   id="model"
                                   value="{{ old('model', $product->model) }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label for="capacity"
                                   class="block text-sm font-medium text-gray-700">
                                Capacidad
                            </label>

                            <input type="text"
                                   name="capacity"
                                   id="capacity"
                                   value="{{ old('capacity', $product->capacity) }}"
                                   placeholder="Ejemplo: 256 GB"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label for="color"
                                   class="block text-sm font-medium text-gray-700">
                                Color
                            </label>

                            <input type="text"
                                   name="color"
                                   id="color"
                                   value="{{ old('color', $product->color) }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label for="imei"
                                   class="block text-sm font-medium text-gray-700">
                                IMEI
                            </label>

                            <input type="text"
                                   name="imei"
                                   id="imei"
                                   value="{{ old('imei', $product->imei) }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label for="purchase_price"
                                   class="block text-sm font-medium text-gray-700">
                                Precio de compra
                            </label>

                            <input type="number"
                                   step="0.01"
                                   min="0"
                                   name="purchase_price"
                                   id="purchase_price"
                                   value="{{ old('purchase_price', $product->purchase_price) }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            @error('purchase_price')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="sale_price"
                                   class="block text-sm font-medium text-gray-700">
                                Precio de venta
                            </label>

                            <input type="number"
                                   step="0.01"
                                   min="0"
                                   name="sale_price"
                                   id="sale_price"
                                   value="{{ old('sale_price', $product->sale_price) }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            @error('sale_price')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="stock"
                                   class="block text-sm font-medium text-gray-700">
                                Stock
                            </label>

                            <input type="number"
                                   min="0"
                                   name="stock"
                                   id="stock"
                                   value="{{ old('stock', $product->stock) }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            @error('stock')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>

                    <div>
                        <label for="description"
                               class="block text-sm font-medium text-gray-700">
                            Descripción
                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="4"
                                  class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox"
                               name="is_active"
                               id="is_active"
                               value="1"
                               {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">

                    <div class="mt-6">
                        
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Imagen del producto
                        </label>

                        @if($product->image)
                            <div class="mb-4">
                                <p class="text-xs text-gray-500 mb-2">
                                    Imagen actual
                                </p>

                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->model }}"
                                    class="w-40 h-40 object-contain border rounded-xl bg-gray-50 p-2"
                                >
                            </div>
                        @endif

                        <input
                            type="file"
                            name="image"
                            accept="image/*"
                            class="block w-full border border-gray-300 rounded-lg p-3"
                        >

                        <p class="text-xs text-gray-500 mt-2">
                            Si no seleccionás una imagen nueva, se conservará la actual.
                        </p>

                        @error('image')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                        <label for="is_active"
                               class="ml-2 text-sm text-gray-700">
                            Producto activo
                        </label>
                    </div>

                    <div class="flex justify-end gap-3 border-t pt-6">
                        <a href="{{ route('products.index') }}"
                           class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                            Guardar cambios
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>