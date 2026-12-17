<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-4">

        <div class="flex justify-between items-center mb-6 print:hidden">
            <a href="{{ route('orders.show', $order) }}"
               class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                ← Volver
            </a>

            <button onclick="window.print()"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                🖨 Imprimir / Guardar PDF
            </button>
        </div>

        <div class="bg-white shadow rounded-lg p-8">

            <div class="text-center border-b pb-6 mb-6">
                <h1 class="text-4xl font-bold text-indigo-700">
                    BALLESTECH
                </h1>

                <p class="text-gray-500">
                    Sistema de Gestión Comercial
                </p>

                <h2 class="text-2xl font-semibold mt-4">
                    Comprobante de Venta
                </h2>
            </div>

            <div class="grid grid-cols-2 gap-8 mb-8">

                <div>
                    <p class="text-gray-500">Cliente</p>

                    <p class="font-bold text-lg">
                        {{ $order->client->name }}
                        {{ $order->client->last_name }}
                    </p>

                    <p>DNI: {{ $order->client->dni }}</p>
                </div>

                <div class="text-right">

                    <p>
                        <strong>Orden:</strong>
                        #{{ $order->id }}
                    </p>

                    <p>
                        <strong>Fecha:</strong>
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </p>

                    <p>
                        <strong>Estado:</strong>
                        {{ ucfirst($order->status) }}
                    </p>

                </div>

            </div>

            <table class="w-full border-collapse">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="border p-3 text-left">
                            Producto
                        </th>

                        <th class="border p-3">
                            Cantidad
                        </th>

                        <th class="border p-3">
                            Precio
                        </th>

                        <th class="border p-3">
                            Subtotal
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($order->items as $item)

                        <tr>

                            <td class="border p-3">
                                {{ $item->product->brand->name }}
                                {{ $item->product->model }}
                            </td>

                            <td class="border p-3 text-center">
                                {{ $item->quantity }}
                            </td>

                            <td class="border p-3 text-center">
                                $ {{ number_format($item->unit_price,2,',','.') }}
                            </td>

                            <td class="border p-3 text-center">
                                $ {{ number_format($item->subtotal,2,',','.') }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

            <div class="text-right mt-8">

                <h2 class="text-3xl font-bold text-indigo-700">

                    Total:
                    $ {{ number_format($order->total,2,',','.') }}

                </h2>

            </div>

            <div class="mt-12 text-center text-gray-500">

                Gracias por elegir BallesTech

            </div>

        </div>

    </div>
</x-app-layout>