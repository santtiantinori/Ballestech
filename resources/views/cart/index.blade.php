<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🛒 Mi carrito
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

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

            <div class="bg-white shadow rounded-lg overflow-hidden">

                @if($cart->items->count())

                    @php
                        $total = 0;
                    @endphp

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-3 text-left">Producto</th>
                                <th class="px-6 py-3 text-center">Cantidad</th>
                                <th class="px-6 py-3 text-right">Precio</th>
                                <th class="px-6 py-3 text-right">Subtotal</th>
                                <th class="px-6 py-3 text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @foreach($cart->items as $item)

                                @php
                                    $subtotal = $item->quantity * $item->unit_price;
                                    $total += $subtotal;
                                @endphp

                                <tr>

                                    <td class="px-6 py-4">
                                        {{ $item->product->brand->name }}
                                        {{ $item->product->model }}
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        {{ $item->quantity }}
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        $ {{ number_format($item->unit_price,2,',','.') }}
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        $ {{ number_format($subtotal,2,',','.') }}
                                    </td>

                                    <td class="px-6 py-4 text-center">

                                        <form action="{{ route('cart.remove', $item) }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700"
                                            >
                                                Eliminar
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                    <div class="p-6 border-t">

                        <div class="text-right text-2xl font-bold mb-6">
                            Total: $ {{ number_format($total,2,',','.') }}
                        </div>

                        <div class="flex justify-end gap-4">

                            <form action="{{ route('cart.clear') }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    style="background:#4b5563;color:white;padding:10px 18px;border:none;border-radius:6px;cursor:pointer;"
                                >
                                    Vaciar carrito
                                </button>

                            </form>

                            <a
                                href="{{ route('cart.confirm') }}"
                                style="background:#16a34a;color:white;padding:10px 18px;border-radius:6px;text-decoration:none;display:inline-block;"
                            >
                                Finalizar compra
                            </a>

                        </div>

                    </div>

                @else

                    <div class="p-10 text-center text-gray-500">
                        No hay productos en el carrito.
                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>