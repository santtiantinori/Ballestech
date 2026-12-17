<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Client;
use App\Models\Order;
use App\Models\Product;
use DomainException;
use Illuminate\Support\Facades\DB;

class StoreCheckout
{
    public function placeOrder(Client $client, array $shipping): Order
    {
        return DB::transaction(function () use ($client, $shipping) {
            $cart = Cart::where('client_id', $client->id)->lockForUpdate()->first();
            $items = $cart?->items()->orderBy('product_id')->lockForUpdate()->get();

            if (!$items || $items->isEmpty()) {
                throw new DomainException('El carrito está vacío.');
            }

            $order = $client->orders()->create([
                'address_id' => $client->addresses()->firstOrCreate($shipping)->id,
                'status' => 'pendiente',
            ]);
            $totalInCents = 0;

            foreach ($items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);

                if (!$product || !$product->is_active) {
                    throw new DomainException('Uno de los productos ya no está disponible.');
                }

                if ($item->quantity > $product->stock) {
                    throw new DomainException('No hay stock suficiente para ' . $product->model . '.');
                }

                $subtotalInCents = (int) round($item->unit_price * 100) * $item->quantity;
                $totalInCents += $subtotalInCents;
                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'subtotal' => $subtotalInCents / 100,
                ]);
                $product->decrement('stock', $item->quantity);
            }

            $order->update(['total' => $totalInCents / 100]);
            $cart->items()->delete();

            return $order;
        }, 3);
    }
}
