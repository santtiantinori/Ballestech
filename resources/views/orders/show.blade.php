<x-app-layout>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 rounded-lg bg-green-100 border border-green-300 text-green-700 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-lg overflow-hidden">

                <div class="p-6 border-b flex justify-between items-center">

                    <div>
                        <h2 class="text-2xl font-bold">
                            Orden #{{ $order->id }}
                        </h2>

                        <p class="text-gray-500 mt-1">
                            Detalle completo de la venta.
                        </p>
                    </div>

                    <div class="flex gap-2">

                        <a href="{{ route('orders.invoice', $order) }}"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            🧾 Factura
                        </a>

                        <a href="{{ route('orders.index') }}"
                        class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                            Volver
                        </a>

                    </div>

                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6 border-b">

                    <div>
                        <p class="text-sm text-gray-500">
                            Cliente
                        </p>

                        <p class="font-semibold text-lg">
                            {{ $order->client ? trim($order->client->name . ' ' . $order->client->last_name) : 'Sin cliente registrado' }}
                        </p>

                        <p class="text-gray-600">
                            DNI: {{ $order->client?->dni ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Usuario que registró la venta
                        </p>

                        <p class="font-semibold text-lg">
                            {{ $order->user?->name ?? 'Tienda online' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Fecha
                        </p>

                        <p class="font-semibold">
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-3">
                            Estado del pedido
                        </p>

                        @php
                            $statusClasses = match ($order->status) {
                                'pendiente'  => 'bg-amber-100 text-amber-800 border-amber-200',
                                'pagado'     => 'bg-green-100 text-green-700 border-green-200',
                                'preparando' => 'bg-blue-100 text-blue-700 border-blue-200',
                                'enviado'    => 'bg-purple-100 text-purple-700 border-purple-200',
                                'entregado'  => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                'cancelado'  => 'bg-red-100 text-red-700 border-red-200',
                                default      => 'bg-gray-100 text-gray-700 border-gray-200',
                            };

                            $statusLabel = match ($order->status) {
                                'pendiente'  => '🟡 Pendiente',
                                'pagado'     => '🟢 Pagado',
                                'preparando' => '🔵 En preparación',
                                'enviado'    => '🟣 Enviado',
                                'entregado'  => '✅ Entregado',
                                'cancelado'  => '🔴 Cancelado',
                                default      => ucfirst($order->status),
                            };
                        @endphp

                        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4">

                            <div class="mb-4">
                                <span class="inline-flex rounded-full border px-3 py-1 text-sm font-bold {{ $statusClasses }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>

                            @if (auth('web')->user()->isAdmin())
                            <form
                                action="{{ route('orders.status', $order) }}"
                                method="POST"
                                class="space-y-3"
                            >
                                @csrf
                                @method('PATCH')

                                <label for="order-status" class="block text-sm font-medium">Cambiar estado</label>
                                <select
                                    id="order-status"
                                    name="status"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                    @foreach ($order->allowedStatuses() as $status)
                                        <option value="{{ $status }}" @selected(old('status', $order->status) === $status)>
                                            {{ $status === 'preparando' ? 'En preparación' : ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>
                                @foreach (['status', 'carrier', 'tracking_number'] as $field)
                                    @error($field) <p role="alert" class="text-sm text-red-700">{{ $message }}</p> @enderror
                                @endforeach

                                <div
                                    id="shippingFields"
                                    class="{{ $order->status === 'enviado' ? '' : 'hidden' }} space-y-3"
                                >

                                    <div>

                                        <label class="block mb-1 text-sm font-medium">
                                            Transportista
                                        </label>

                                        <select
                                            name="carrier"
                                            class="w-full rounded-lg border-gray-300 shadow-sm"
                                        >

                                            <option value="">Seleccione...</option>

                                            <option
                                                value="Andreani"
                                                @selected($order->carrier == 'Andreani')
                                            >
                                                Andreani
                                            </option>

                                            <option
                                                value="OCA"
                                                @selected($order->carrier == 'OCA')
                                            >
                                                OCA
                                            </option>

                                            <option
                                                value="Correo Argentino"
                                                @selected($order->carrier == 'Correo Argentino')
                                            >
                                                Correo Argentino
                                            </option>

                                            <option
                                                value="Retiro en sucursal"
                                                @selected($order->carrier == 'Retiro en sucursal')
                                            >
                                                Retiro en sucursal
                                            </option>

                                        </select>

                                    </div>


                                    <div>

                                        <label class="block mb-1 text-sm font-medium">
                                            Código de seguimiento
                                        </label>

                                        <input
                                            type="text"
                                            name="tracking_number"
                                            value="{{ $order->tracking_number }}"
                                            class="w-full rounded-lg border-gray-300 shadow-sm"
                                        >

                                    </div>

                                </div>

                                <button
                                    type="submit"
                                    class="w-full rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white transition hover:bg-indigo-700"
                                >
                                    Guardar cambios
                                </button>
                            </form>
                            @else
                                <p class="text-sm text-gray-600">Solo un administrador puede cambiar el estado del pedido.</p>
                            @endif

                        </div>
                    </div>
                </div>

                <div class="p-6">

                    <h3 class="text-xl font-bold mb-4">
                        Productos vendidos
                    </h3>

                    <div class="overflow-x-auto">

                        <table class="min-w-full">

                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left">
                                        Producto
                                    </th>

                                    <th class="px-6 py-3 text-center">
                                        Cantidad
                                    </th>

                                    <th class="px-6 py-3 text-right">
                                        Precio unitario
                                    </th>

                                    <th class="px-6 py-3 text-right">
                                        Subtotal
                                    </th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($order->items as $item)

                                    <tr class="border-t">

                                        <td class="px-6 py-4">
                                            {{ $item->product->brand->name }}
                                            {{ $item->product->model }}
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            {{ $item->quantity }}
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4 text-right">
                                            $ {{ number_format($item->unit_price, 2, ',', '.') }}
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4 text-right font-semibold">
                                            $ {{ number_format($item->subtotal, 2, ',', '.') }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div class="mt-6 text-right text-3xl font-bold">
                        Total: $ {{ number_format($order->total, 2, ',', '.') }}
                    </div>

                </div>

            </div>

    </div>

        <script>

        document.addEventListener('DOMContentLoaded', () => {

            const status = document.querySelector('select[name="status"]');

            const shipping = document.getElementById('shippingFields');

            if (!status || !shipping) return;

            status.addEventListener('change', () => {

                if(status.value === 'enviado'){

                    shipping.classList.remove('hidden');

                }else{

                    shipping.classList.add('hidden');

                }

            });

        });

        </script>

</x-app-layout>
