<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Exports\OrdersExport;
use Maatwebsite\Excel\Facades\Excel;

class OrderController extends Controller
{
    /**
     * Lista todos los pedidos.
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'client']);

        // Buscar por número de orden
        if ($request->filled('order')) {
            $query->where('id', $request->order);
        }

        // Buscar por cliente
        if ($request->filled('client')) {
            $query->whereHas('client', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->client . '%')
                ->orWhere('last_name', 'like', '%' . $request->client . '%');
            });
        }

        // Filtrar por estado
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Fecha desde
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        // Fecha hasta
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $orders = $query
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders'));
    }

    /**
     * Muestra el detalle de un pedido.
     */
    public function show(Order $order)
    {
        $order->load([
            'user',
            'client',
            'items.product',
        ]);

        return view('orders.show', compact('order'));
    }
    
    public function invoice(Order $order)
    {
    $order->load([
        'user',
        'client',
        'items.product.brand',
    ]);

    return view('orders.invoice', compact('order'));
    }

    public function export()
    {
    return Excel::download(
        new OrdersExport(),
        'ordenes_' . now()->format('Y-m-d_H-i') . '.xlsx'
    );
    }
    
    /**
     * Actualiza el estado del pedido.
     */
    public function updateStatus(\App\Http\Requests\UpdateOrderStatusRequest $request, Order $order)
    {
        $order->updateStatusDetails($request->validated());
        return back()->with('success', 'Estado del pedido actualizado correctamente.');
    }
}