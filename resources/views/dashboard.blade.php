<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                {{ auth('web')->user()->isAdmin() ? 'Panel Admin' : 'Panel VENDEDOR' }}
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Resumen general de BallesTech
            </p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <h3 class="text-2xl font-bold text-gray-900">
                    Bienvenido a BallesTech
                </h3>

                <p class="mt-2 text-gray-500">
                    Desde este panel podés administrar la tienda y consultar sus ventas.
                </p>
            </div>

            <!-- Gestión principal -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                <a href="{{ route('products.index') }}"
                   class="group rounded-2xl bg-indigo-600 p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-100">
                                Productos
                            </p>

                            <p class="mt-3 text-4xl font-bold text-white">
                                {{ $productCount }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-white/20 p-3 text-3xl">
                            📦
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between text-sm font-semibold text-white">
                        <span>Administrar productos</span>
                        <span class="transition group-hover:translate-x-1">→</span>
                    </div>
                </a>

                <a href="{{ route('brands.index') }}"
                   class="group rounded-2xl bg-emerald-600 p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-100">
                                Marcas
                            </p>

                            <p class="mt-3 text-4xl font-bold text-white">
                                {{ $brandCount }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-white/20 p-3 text-3xl">
                            🏷️
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between text-sm font-semibold text-white">
                        <span>Administrar marcas</span>
                        <span class="transition group-hover:translate-x-1">→</span>
                    </div>
                </a>

                <a href="{{ route('categories.index') }}"
                   class="group rounded-2xl bg-amber-500 p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-wide text-amber-100">
                                Categorías
                            </p>

                            <p class="mt-3 text-4xl font-bold text-white">
                                {{ $categoryCount }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-white/20 p-3 text-3xl">
                            📂
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between text-sm font-semibold text-white">
                        <span>Administrar categorías</span>
                        <span class="transition group-hover:translate-x-1">→</span>
                    </div>
                </a>

            </div>

            <!-- Estadísticas de ventas -->
            <div class="mt-8">
                <h3 class="text-xl font-bold text-gray-900">
                    Estadísticas de ventas
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Resumen de la actividad comercial registrada.
                </p>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-5">

                <a href="{{ route('clients.index') }}"
                   class="rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">
                                Clientes
                            </p>

                            <p class="mt-3 text-3xl font-bold text-gray-900">
                                {{ $clientCount }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-blue-100 p-3 text-3xl">
                            👥
                        </div>
                    </div>
                </a>

                <a href="{{ route('orders.index') }}"
                   class="rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">
                                Ventas realizadas
                            </p>

                            <p class="mt-3 text-3xl font-bold text-gray-900">
                                {{ $orderCount }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-purple-100 p-3 text-3xl">
                            🧾
                        </div>
                    </div>
                </a>

                <div class="rounded-2xl bg-white p-6 shadow-sm">

                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">
                                Ingresos totales
                            </p>

                            <p class="mt-3 text-3xl font-bold text-green-600">
                                $ {{ number_format($totalRevenue, 2, ',', '.') }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-green-100 p-3 text-3xl">
                            💰
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm">

                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">
                                Productos vendidos
                            </p>

                            <p class="mt-3 text-3xl font-bold text-gray-900">
                                {{ $productsSold }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-orange-100 p-3 text-3xl">
                            🛍️
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">
                                Ganancia total
                            </p>

                            <p class="mt-3 text-3xl font-bold text-emerald-600">
                                $ {{ number_format($totalProfit, 2, ',', '.') }}
                            </p>

                        </div>

                        <div class="rounded-xl bg-emerald-100 p-3 text-3xl">
                            📈
                        </div>

                    </div>

                </div>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

    <div class="rounded-2xl bg-red-50 border border-red-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-red-600 text-sm font-semibold uppercase">
                    Sin stock
                </p>

                <h2 class="text-4xl font-bold text-red-700 mt-2">
                    {{ $outOfStockCount }}
                </h2>

                <p class="text-sm text-red-500 mt-2">
                    Productos agotados.
                </p>
            </div>

            <div class="text-5xl">
                ❌
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-yellow-50 border border-yellow-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-yellow-700 text-sm font-semibold uppercase">
                    Stock bajo
                </p>

                <h2 class="text-4xl font-bold text-yellow-700 mt-2">
                    {{ $lowStockCount }}
                </h2>

                <p class="text-sm text-yellow-600 mt-2">
                    Productos con 5 unidades o menos.
                </p>
            </div>

            <div class="text-5xl">
                ⚠️
            </div>
        </div>
    </div>

</div>


        @if($lowStockProducts->count())

<div class="mt-6 rounded-2xl bg-white p-6 shadow-sm">

    <h3 class="text-lg font-semibold text-gray-900">
        🚨 Productos que necesitan reposición
    </h3>

    <p class="mt-1 text-sm text-gray-500">
        Productos con stock crítico.
    </p>

    <div class="mt-6 overflow-x-auto">

        <table class="min-w-full">

            <thead>

                <tr class="border-b">

                    <th class="py-3 text-left">Producto</th>
                    <th class="py-3 text-left">Marca</th>
                    <th class="py-3 text-center">Stock</th>
                    <th class="py-3 text-center">Estado</th>

                </tr>

            </thead>

            <tbody>

                @foreach($lowStockProducts as $product)

                <tr class="border-b">

                    <td class="py-3">
                        {{ $product->model }}
                    </td>

                    <td class="py-3">
                        {{ $product->brand->name }}
                    </td>

                    <td class="py-3 text-center font-bold">
                        {{ $product->stock }}
                    </td>

                    <td class="py-3 text-center">

                        @if($product->stock <= 0)

                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                Sin stock
                            </span>

                        @else

                            <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                Stock bajo
                            </span>

                        @endif

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endif

            <!-- Última venta -->
            <div class="mt-8 rounded-2xl bg-white p-6 shadow-sm">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            Última venta
                        </h3>

                        @if($lastOrder)
                            <p class="mt-2 text-gray-600">
                                Orden #{{ $lastOrder->id }}
                                · {{ $lastOrder->client->name }} {{ $lastOrder->client->last_name }}
                                · {{ $lastOrder->created_at->format('d/m/Y H:i') }}
                            </p>

                            <p class="mt-1 text-2xl font-bold text-gray-900">
                                $ {{ number_format($lastOrder->total, 2, ',', '.') }}
                            </p>
                        @else
                            <p class="mt-2 text-gray-500">
                                Todavía no hay ventas registradas.
                            </p>
                        @endif
                    </div>

                    @if($lastOrder)
                        <a href="{{ route('orders.show', $lastOrder) }}"
                           class="inline-block rounded-lg bg-indigo-600 px-5 py-2 font-semibold text-white transition hover:bg-indigo-700">
                            Ver última orden
                        </a>
                    @endif

                </div>

            </div>

            <!-- Productos más vendidos -->
            <div class="mt-8 rounded-2xl bg-white p-6 shadow-sm">

                <h3 class="text-lg font-semibold text-gray-900">
                    🏆 Productos más vendidos
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Ranking de productos según las ventas registradas.
                </p>

                <div class="mt-5 overflow-hidden rounded-xl border border-gray-200">

                    <table class="min-w-full">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                    #
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                    Producto
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                    Marca
                                </th>

                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500">
                                    Vendidos
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">

                            @forelse($topProducts as $index => $product)

                                <tr>

                                    <td class="px-6 py-4 font-bold text-indigo-600">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        {{ $product->model }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $product->brand_name }}
                                    </td>

                                    <td class="px-6 py-4 text-right font-bold text-green-600">
                                        {{ $product->total_sold }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                                        Todavía no hay productos vendidos.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- Gráfico de ventas -->
            <div class="mt-8 rounded-2xl bg-white p-6 shadow-sm">

                <h3 class="text-lg font-semibold text-gray-900">
                    📊 Ventas por producto
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Visualización de los productos más vendidos.
                </p>

                <div class="mt-6">
                    <canvas id="salesChart"></canvas>
                </div>

            </div>

            <!-- Accesos rápidos -->
            <div class="mt-8 rounded-2xl bg-white p-6 shadow-sm">

                <h3 class="text-lg font-semibold text-gray-900">
                    Accesos rápidos
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Creá nuevos registros directamente desde el dashboard.
                </p>

                <div class="mt-5 flex flex-wrap gap-3">

                    <a href="{{ route('products.create') }}"
                       class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        + Nuevo producto
                    </a>

                    <a href="{{ route('brands.create') }}"
                       class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                        + Nueva marca
                    </a>

                    <a href="{{ route('categories.create') }}"
                       class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-amber-600">
                        + Nueva categoría
                    </a>

                    <a href="{{ route('clients.create') }}"
                       class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                        + Nuevo cliente
                    </a>

                </div>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('salesChart');

if (ctx) {

    new Chart(ctx, {

        type: 'bar',

        data: {

            labels: @json($salesChartLabels),

            datasets: [{

                label: 'Unidades vendidas',

                data: @json($salesChartData),

                backgroundColor: [
                    '#4F46E5',
                    '#10B981',
                    '#F59E0B',
                    '#EF4444',
                    '#06B6D4'
                ],

                borderRadius: 8

            }]

        },

        options: {

            responsive: true,

            plugins: {

                legend: {

                    display: false

                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        precision: 0

                    }

                }

            }

        }

    });

}

</script>
    
</x-app-layout>
