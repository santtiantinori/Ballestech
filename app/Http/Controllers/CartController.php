<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Client;
use App\Models\Order;
use App\Models\OrderItem;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::with('items.product')
            ->firstOrCreate(
                ['user_id' => Auth::id()]
            );

        return view('cart.index', compact('cart'));
    }   

    public function add(Product $product)
    {
        if ($product->stock <= 0) {
            return back()->with('error', 'Este producto no tiene stock disponible.');
        }

        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id(),
        ]);

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            if ($cartItem->quantity >= $product->stock) {
                return back()->with('error', 'No hay más stock disponible para este producto.');
            }

            $cartItem->increment('quantity');
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => 1,
                'unit_price' => $product->sale_price,
            ]);
        }

        return back()->with('success', 'Producto agregado al carrito.');
    }

    public function update(Request $request, CartItem $cartItem)
    {

    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Producto eliminado del carrito.');
    }

    public function clear()
    {
        $cart = Cart::where('user_id', Auth::id())->first();

        if ($cart) {
            $cart->items()->delete();
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'El carrito fue vaciado.');
    }

        public function confirm()
    {
        $cart = Cart::with('items.product.brand')
            ->where('user_id', Auth::id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'El carrito está vacío.');
        }

        $clients = Client::where('is_active', true)
            ->orderBy('last_name')
            ->orderBy('name')
            ->get();

        return view('cart.confirm', compact('cart', 'clients'));
    }

        public function checkout(Request $request)
        {
            $request->validate([
                'client_id' => ['required', 'exists:clients,id'],
            ]);

            $cart = Cart::with('items.product')
                ->where('user_id', Auth::id())
                ->first();

            if (!$cart || $cart->items->isEmpty()) {
                return redirect()
                    ->route('cart.index')
                    ->with('error', 'El carrito está vacío.');
            }

            try {
                $order = DB::transaction(function () use ($cart, $request) {

                    $total = 0;

                    foreach ($cart->items as $item) {
                        $product = Product::lockForUpdate()->find($item->product_id);

                    if ($item->quantity > $product->stock) {
                            throw new \Exception(
                                'No hay stock suficiente para ' .
                                $item->product->model . '.'
                            );
                        }

                        $total += $item->quantity * $item->unit_price;
                    }

                    $order = Order::create([
                        'user_id' => Auth::id(),
                        'client_id' => $request->client_id,
                        'total' => $total,
                        'status' => 'pagado',
                    ]);

                    foreach ($cart->items as $item) {

                        OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $item->product_id,
                            'quantity' => $item->quantity,
                            'unit_price' => $item->unit_price,
                            'subtotal' => $item->quantity * $item->unit_price,
                        ]);

                        $product->decrement('stock', $item->quantity);
                    }

                    $cart->items()->delete();

                    return $order;
                });

                return redirect()
                    ->route('cart.index')
                    ->with(
                        'success',
                        'Compra realizada correctamente. Orden N° ' . $order->id
                    );

            } catch (\Exception $e) {
                return redirect()
                    ->route('cart.confirm')
                    ->with('error', $e->getMessage());
            }
        }
}