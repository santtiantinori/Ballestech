<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Nueva marca
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Agregá una marca al catálogo de BallesTech.
            </p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                <form action="{{ route('brands.store') }}"
                      method="POST"
                      class="space-y-6 p-6">

                    @csrf

                    <div>
                        <label for="name"
                               class="block text-sm font-medium text-gray-700">
                            Nombre
                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name') }}"
                               class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                        @error('name')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="logo"
                               class="block text-sm font-medium text-gray-700">
                            Logo
                        </label>

                        <input type="text"
                               name="logo"
                               id="logo"
                               value="{{ old('logo') }}"
                               placeholder="Ejemplo: apple.png"
                               class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                        <p class="mt-2 text-sm text-gray-500">
                            Por ahora guardaremos solamente el nombre o la ruta del archivo.
                        </p>

                        @error('logo')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox"
                               name="is_active"
                               id="is_active"
                               value="1"
                               checked
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">

                        <label for="is_active"
                               class="ml-2 text-sm text-gray-700">
                            Marca activa
                        </label>
                    </div>

                    <div class="flex justify-end gap-3 border-t pt-6">
                        <a href="{{ route('brands.index') }}"
                           class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                            Guardar marca
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>