<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Marcas
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Administración del catálogo de BallesTech
                </p>
            </div>

            <a href="{{ route('brands.create') }}"
               class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                + Nueva marca
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Listado de marcas
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Desde acá podés crear, editar y eliminar marcas.
                    </p>
                </div>

                @if ($brands->isEmpty())
                    <div class="px-6 py-16 text-center">
                        <p class="text-lg font-medium text-gray-700">
                            Todavía no hay marcas cargadas.
                        </p>

                        <p class="mt-2 text-sm text-gray-500">
                            Creá la primera marca para comenzar a organizar los productos.
                        </p>

                        <a href="{{ route('brands.create') }}"
                           class="mt-6 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                            Crear primera marca
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        ID
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Nombre
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Logo
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Estado
                                    </th>

                                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500">
                                        Acciones
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach ($brands as $brand)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $brand->id }}
                                        </td>

                                        <td class="px-6 py-4 font-medium text-gray-900">
                                            {{ $brand->name }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $brand->logo ?: 'Sin logo' }}
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($brand->is_active)
                                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                                    Activa
                                                </span>
                                            @else
                                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                                    Inactiva
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 text-right text-sm">
                                            <a href="{{ route('brands.edit', $brand) }}"
                                               class="font-semibold text-indigo-600 hover:text-indigo-900">
                                                Editar
                                            </a>

                                            <form action="{{ route('brands.destroy', $brand) }}"
                                                  method="POST"
                                                  class="ml-4 inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="font-semibold text-red-600 hover:text-red-900"
                                                        onclick="return confirm('¿Seguro que querés eliminar esta marca?')">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>