<x-app-layout>

    <x-slot name="header">
        <div class="flex w-full items-center justify-between">

            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Clientes
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Administración de clientes de BallesTech
                </p>
            </div>

            <a href="{{ route('clients.create') }}"
               class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                + Nuevo cliente
            </a>

        </div>
    </x-slot>

    <div class="py-12">

        @if(session('success'))
            <div class="mx-auto mb-6 max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg border border-green-200 bg-green-100 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <form action="{{ route('clients.index') }}"
            method="GET"
            class="mb-6 rounded-xl bg-white p-4 shadow-sm">

            <div class="flex flex-col gap-3 sm:flex-row">

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Buscar por nombre, apellido, DNI o email..."
                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                <button
                    type="submit"
                    class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    Buscar
                </button>

                @if($search)
                    <a href="{{ route('clients.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-100">
                        Limpiar
                    </a>
                @endif

            </div>

        </form>

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Listado de clientes
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Desde acá podés crear, editar y eliminar clientes.
                    </p>

                </div>

                @if($clients->isEmpty())

                    <div class="px-6 py-16 text-center">

                        <p class="text-lg font-medium text-gray-700">
                            Todavía no hay clientes cargados.
                        </p>

                        <p class="mt-2 text-sm text-gray-500">
                            Registrá el primer cliente para comenzar.
                        </p>

                        <a href="{{ route('clients.create') }}"
                           class="mt-6 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                            Crear primer cliente
                        </a>

                    </div>

                @else

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">

                                <tr>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Cliente
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        DNI
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Email
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Teléfono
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

                                @foreach($clients as $client)

                                    <tr class="hover:bg-gray-50">

                                        <td class="px-6 py-4 font-medium text-gray-900">
                                            {{ $client->last_name }}, {{ $client->name }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            {{ $client->dni }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            {{ $client->email }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            {{ $client->phone ?: 'Sin teléfono' }}
                                        </td>

                                        <td class="px-6 py-4">

                                            @if($client->is_active)

                                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                                    Activo
                                                </span>

                                            @else

                                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                                    Inactivo
                                                </span>

                                            @endif

                                        </td>

                                        <td class="px-6 py-4 text-right text-sm">

                                            <a href="{{ route('clients.edit', $client) }}"
                                               class="font-semibold text-indigo-600 hover:text-indigo-900">
                                                Editar
                                            </a>

                                            <form action="{{ route('clients.destroy', $client) }}"
                                                  method="POST"
                                                  class="ml-4 inline">

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="font-semibold text-red-600 hover:text-red-900"
                                                    onclick="return confirm('¿Seguro que querés eliminar este cliente?')">
                                                    Eliminar
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                        @if($clients->hasPages())
                            <div class="border-t px-6 py-4">
                                {{ $clients->links() }}
                            </div>
                        @endif

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>