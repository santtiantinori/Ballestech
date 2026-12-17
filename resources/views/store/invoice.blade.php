<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <title>
        Factura Pedido #{{ $order->id }}
    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px;
            color: #111827;
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        .header {
            border-bottom: 3px solid #4f46e5;
            padding-bottom: 20px;
            margin-bottom: 28px;
        }

        .brand {
            color: #4f46e5;
            font-size: 28px;
            font-weight: bold;
        }

        .subtitle {
            margin-top: 4px;
            color: #6b7280;
        }

        .invoice-title {
            float: right;
            text-align: right;
        }

        .invoice-title h1 {
            margin: 0;
            font-size: 24px;
        }

        .invoice-title p {
            margin: 5px 0 0;
            color: #6b7280;
        }

        .clear {
            clear: both;
        }

        .information {
            margin-bottom: 28px;
        }

        .information-table {
            width: 100%;
            border-collapse: collapse;
        }

        .information-table td {
            width: 50%;
            vertical-align: top;
            padding: 14px;
            border: 1px solid #e5e7eb;
        }

        .information-title {
            margin-bottom: 8px;
            color: #6b7280;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .client-name {
            margin-bottom: 5px;
            font-size: 15px;
            font-weight: bold;
        }

        .products {
            width: 100%;
            border-collapse: collapse;
        }

        .products th {
            padding: 11px;
            color: white;
            background: #4f46e5;
            text-align: left;
        }

        .products td {
            padding: 11px;
            border-bottom: 1px solid #e5e7eb;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .total-box {
            width: 320px;
            margin-top: 25px;
            margin-left: auto;
        }

        .total-table {
            width: 100%;
            border-collapse: collapse;
        }

        .total-table td {
            padding: 12px;
            border: 1px solid #e5e7eb;
        }

        .total-label {
            font-size: 15px;
            font-weight: bold;
        }

        .total-value {
            color: #4f46e5;
            font-size: 21px;
            font-weight: bold;
            text-align: right;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            color: #92400e;
            background: #fef3c7;
            border-radius: 12px;
            font-weight: bold;
        }

        .footer {
            position: fixed;
            right: 35px;
            bottom: 25px;
            left: 35px;
            padding-top: 12px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            font-size: 10px;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="header">

        <div class="invoice-title">
            <h1>FACTURA</h1>

            <p>
                Pedido #{{ $order->id }}
            </p>
        </div>

        <div class="brand">
            BALLESTECH
        </div>

        <div class="subtitle">
            Tecnología · Celulares · Notebooks · Accesorios
        </div>

        <div class="clear"></div>

    </div>

    <div class="information">

        <table class="information-table">

            <tr>

                <td>
                    <div class="information-title">
                        Cliente
                    </div>

                    <div class="client-name">
                        {{ $order->client->name }}
                        {{ $order->client->last_name }}
                    </div>

                    <div>
                        DNI: {{ $order->client->dni }}
                    </div>

                    <div>
                        Email: {{ $order->client->email }}
                    </div>
                </td>

                <td>
                    <div class="information-title">
                        Datos del pedido
                    </div>

                    <div>
                        Fecha:
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </div>

                    <div style="margin-top: 8px;">
                        Estado:
                        <span class="status">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </td>

            </tr>

        </table>

    </div>

    <table class="products">

        <thead>
            <tr>
                <th>Producto</th>
                <th class="center">Cantidad</th>
                <th class="right">Precio unitario</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($order->items as $item)

                <tr>
                    <td>
                        {{ $item->product->brand?->name }}
                        {{ $item->product->model }}
                    </td>

                    <td class="center">
                        {{ $item->quantity }}
                    </td>

                    <td class="right">
                        ${{ number_format($item->unit_price, 0, ',', '.') }}
                    </td>

                    <td class="right">
                        ${{ number_format($item->subtotal, 0, ',', '.') }}
                    </td>
                </tr>

            @endforeach

        </tbody>

    </table>

    <div class="total-box">

        <table class="total-table">
            <tr>
                <td class="total-label">
                    TOTAL
                </td>

                <td class="total-value">
                    ${{ number_format($order->total, 0, ',', '.') }}
                </td>
            </tr>
        </table>

    </div>

    <div class="footer">
        BallesTech · Documento generado el {{ now()->format('d/m/Y H:i') }}
    </div>

</body>

</html>