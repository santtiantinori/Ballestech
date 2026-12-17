<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Categorías
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Administración del catálogo de BallesTech
                </p>
            </div>

            <a href="{{ route('categories.create') }}"
               class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                + Nueva categoría
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @foreach (['error' => 'red', 'success' => 'green'] as $type => $color)
                @if (session($type))
                    <div role="{{ $type === 'error' ? 'alert' : 'status' }}"
                         class="mb-4 rounded-lg p-4 {{ $color === 'red' ? 'bg-red-50 text-red-800' : 'bg-green-50 text-green-800' }}">
                        {{ session($type) }}
                    </div>
                @endif
            @endforeach

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Listado de categorías
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Desde acá podés crear, editar y eliminar categorías.
                    </p>
                </div>

                @if ($categories->isEmpty())
                    <div class="px-6 py-16 text-center">
                        <p class="text-lg font-medium text-gray-700">
                            Todavía no hay categorías cargadas.
                        </p>

                        <p class="mt-2 text-sm text-gray-500">
                            Creá la primera categoría para comenzar a organizar los productos.
                        </p>

                        <a href="{{ route('categories.create') }}"
                           class="mt-6 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                            Crear primera categoría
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
                                        Estado
                                    </th>

                                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500">
                                        Acciones
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach ($categories as $category)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $category->id }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="font-medium text-gray-900">
                                                {{ $category->name }}
                                            </div>

                                            <div class="mt-1 text-sm text-gray-500">
                                                {{ $category->description ?: 'Sin descripción' }}
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($category->is_active)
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
                                            <a href="{{ route('categories.edit', $category) }}"
                                               class="font-semibold text-indigo-600 hover:text-indigo-900">
                                                Editar
                                            </a>

                                            <form action="{{ route('categories.destroy', $category) }}"
                                                  method="POST"
                                                  class="ml-4 inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="font-semibold text-red-600 hover:text-red-900"
                                                        onclick="return confirm('¿Seguro que querés eliminar esta categoría?')">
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