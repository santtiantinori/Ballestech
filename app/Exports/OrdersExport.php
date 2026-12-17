<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class OrdersExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function collection()
    {
        return Order::with(['client', 'user'])
            ->orderByDesc('id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'N° Orden',
            'Cliente',
            'Usuario',
            'Fecha',
            'Estado',
            'Total',
        ];
    }

    public function map($order): array
    {
        return [
            $order->id,
            $order->client->name . ' ' . $order->client->last_name,
            $order->user->name,
            $order->created_at->format('d/m/Y H:i'),
            ucfirst($order->status),
            $order->total,
        ];
    }
}