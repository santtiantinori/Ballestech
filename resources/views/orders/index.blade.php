<x-app-layout>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 rounded-lg bg-green-100 border border-green-300 text-green-700 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-lg">

                <div class="p-6 border-b flex items-center justify-between">

                    <div>
                        <h2 class="text-2xl font-bold">
                            📦 Órdenes de venta
                        </h2>

                        <p class="text-gray-500 mt-1">
                            Historial de compras realizadas.
                        </p>
                    </div>

                    <a href="{{ route('orders.export') }}"
                    class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg shadow transition">
                        📊 Exportar Excel
                    </a>

                </div>

                <!-- Filtros -->
                <form method="GET"
                    action="{{ route('orders.index') }}"
                    class="border-b bg-gray-50 p-6">

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-5">

                        <div>
                            <label for="order" class="mb-1 block text-sm font-medium text-gray-700">
                                N° de orden
                            </label>

                            <input
                                type="number"
                                id="order"
                                name="order"
                                value="{{ request('order') }}"
                                placeholder="Ej.: 3"
                                min="1"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>

                        <div>
                            <label for="client" class="mb-1 block text-sm font-medium text-gray-700">
                                Cliente
                            </label>

                            <input
                                type="text"
                                id="client"
                                name="client"
                                value="{{ request('client') }}"
                                placeholder="Nombre o apellido"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>

                        <div>
                            <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
                                Estado
                            </label>

                            <select
                                id="status"
                                name="status"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Todos</option>
                                <option value="pendiente" @selected(request('status') === 'pendiente')>
                                    Pendiente
                                </option>
                                <option value="pagado" @selected(request('status') === 'pagado')>
                                    Pagado
                                </option>
                                <option value="preparando" @selected(request('status') === 'preparando')>
                                    En preparación
                                </option>
                                <option value="enviado" @selected(request('status') === 'enviado')>
                                    Enviado
                                </option>
                                <option value="entregado" @selected(request('status') === 'entregado')>
                                    Entregado
                                </option>
                                <option value="cancelado" @selected(request('status') === 'cancelado')>
                                    Cancelado
                                </option>
                            </select>
                        </div>

                        <div>
                            <label for="from" class="mb-1 block text-sm font-medium text-gray-700">
                                Desde
                            </label>

                            <input
                                type="date"
                                id="from"
                                name="from"
                                value="{{ request('from') }}"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>

                        <div>
                            <label for="to" class="mb-1 block text-sm font-medium text-gray-700">
                                Hasta
                            </label>

                            <input
                                type="date"
                                id="to"
                                name="to"
                                value="{{ request('to') }}"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>

                    </div>

                    <div class="mt-4 flex flex-wrap justify-end gap-3">

                        <a href="{{ route('orders.index') }}"
                        class="rounded-lg bg-gray-500 px-5 py-2 font-semibold text-white transition hover:bg-gray-600">
                            Limpiar
                        </a>

                        <button
                            type="submit"
                            class="rounded-lg bg-indigo-600 px-5 py-2 font-semibold text-white transition hover:bg-indigo-700"
                        >
                            🔍 Buscar
                        </button>

                    </div>

                </form>

                @if($orders->count())

                    <table class="min-w-full">

                        <thead class="bg-gray-100">

                            <tr>

                                <th class="px-6 py-3 text-left">N°</th>

                                <th class="px-6 py-3 text-left">
                                    Cliente
                                </th>

                                <th class="px-6 py-3 text-left">
                                    Usuario
                                </th>

                                <th class="px-6 py-3 text-right">
                                    Total
                                </th>

                                <th class="px-6 py-3 text-center">
                                    Estado
                                </th>

                                <th class="px-6 py-3 text-center">
                                    Fecha
                                </th>

                                <th class="px-6 py-3 text-center">
                                    Acciones
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($orders as $order)

                                <tr class="border-t">

                                    <td class="px-6 py-4">
                                        #{{ $order->id }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $order->client->name }}
                                        {{ $order->client->last_name }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $order->user?->name ?? 'Tienda online' }}
                                    </td>

                                    <td class="px-6 py-4 text-right font-semibold">
                                        $ {{ number_format($order->total,2,',','.') }}
                                    </td>

                                    <td class="px-6 py-4 text-center">

                                        @php
                                            $statusClasses = match ($order->status) {
                                                'pendiente'  => 'bg-amber-100 text-amber-800',
                                                'pagado'     => 'bg-green-100 text-green-700',
                                                'preparando' => 'bg-blue-100 text-blue-700',
                                                'enviado'    => 'bg-purple-100 text-purple-700',
                                                'entregado'  => 'bg-emerald-100 text-emerald-700',
                                                'cancelado'  => 'bg-red-100 text-red-700',
                                                default      => 'bg-gray-100 text-gray-700',
                                            };

                                            $statusLabel = match ($order->status) {
                                                'pendiente'  => 'Pendiente',
                                                'pagado'     => 'Pagado',
                                                'preparando' => 'En preparación',
                                                'enviado'    => 'Enviado',
                                                'entregado'  => 'Entregado',
                                                'cancelado'  => 'Cancelado',
                                                default      => ucfirst($order->status),
                                            };
                                        @endphp

                                        <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusClasses }}">
                                            {{ $statusLabel }}
                                        </span>

                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="px-6 py-4 text-center">

                                        <a
                                            href="{{ route('orders.show', $order) }}"
                                            class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg"
                                        >
                                            Ver
                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                    <div class="p-6">

                        {{ $orders->links() }}

                    </div>

                @else

                    <div class="p-8 text-center text-gray-500">

                        No existen órdenes registradas.

                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>