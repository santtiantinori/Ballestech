<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Confirmar compra
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('error'))
                <div class="mb-4 rounded-lg border border-red-400 bg-red-100 px-4 py-3 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-lg p-6">

                <h3 class="text-xl font-bold mb-6">
                    Resumen de compra
                </h3>

                @php
                    $total = 0;
                @endphp

                <div class="space-y-4 mb-6">

                    @foreach($cart->items as $item)

                        @php
                            $subtotal = $item->quantity * $item->unit_price;
                            $total += $subtotal;
                        @endphp

                        <div class="flex justify-between border-b pb-3">

                            <div>
                                <p class="font-semibold">
                                    {{ $item->product->brand->name }}
                                    {{ $item->product->model }}
                                </p>

                                <p class="text-sm text-gray-600">
                                    Cantidad: {{ $item->quantity }}
                                </p>
                            </div>

                            <div class="font-semibold">
                                $ {{ number_format($subtotal, 2, ',', '.') }}
                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="text-right text-2xl font-bold mb-6">
                    Total: $ {{ number_format($total, 2, ',', '.') }}
                </div>

                <form action="{{ route('cart.checkout') }}" method="POST">
                    @csrf

                    <div class="mb-6">

                        <label for="client_id" class="block font-semibold mb-2">
                            Cliente
                        </label>

                        <select
                            name="client_id"
                            id="client_id"
                            required
                            class="w-full rounded-lg border-gray-300 shadow-sm"
                        >
                            <option value="">Seleccionar cliente</option>

                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">
                                    {{ $client->last_name }},
                                    {{ $client->name }}
                                    - DNI {{ $client->dni }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div class="flex justify-end gap-3">

                        <a
                            href="{{ route('cart.index') }}"
                            style="background:#6b7280;color:white;padding:10px 18px;border-radius:6px;text-decoration:none;"
                        >
                            Volver
                        </a>

                        <button
                            type="submit"
                            style="background:#16a34a;color:white;padding:10px 18px;border:none;border-radius:6px;cursor:pointer;"
                        >
                            Confirmar compra
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>