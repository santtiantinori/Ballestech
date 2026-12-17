<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Http\Requests\CheckoutRequest;
use App\Services\StoreCheckout;
use App\Models\Favorite;

use Barryvdh\DomPDF\Facade\Pdf;

class StoreController extends Controller
{
    /**
     * Mostrar el catálogo público.
     */
    public function catalog()
    {
        $query = Product::with(['brand', 'category'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->where('stock', '>', 0)
            ->where('is_active', true);

        // Buscar por texto
        if (request('search')) {
            $search = request('search');

            $query->where(function ($q) use ($search) {
                $q->where('model', 'like', "%{$search}%")
                ->orWhere('capacity', 'like', "%{$search}%")
                ->orWhere('color', 'like', "%{$search}%")
                ->orWhereHas('brand', function ($b) use ($search) {
                    $b->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('categories', function ($c) use ($search) {
                    $c->where('name', 'like', "%{$search}%");
                });
            });
        }

        // Categoría
        if (request('category')) {
            $query->whereHas('categories', fn ($categories) => $categories->whereKey(request('category')));
        }

        // Marca
        if (request('brand')) {
            $query->where('brand_id', request('brand'));
        }

        $sort = request('sort', 'latest');

        switch ($sort) {
            case 'price_asc':
                $query->orderBy('sale_price', 'asc');
                break;

            case 'price_desc':
                $query->orderBy('sale_price', 'desc');
                break;

            default:
                $query->latest();
                break;
        }

        $products = $query
            ->paginate(12)
            ->withQueryString();

        $categories = \App\Models\Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $brands = \App\Models\Brand::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('store.catalog', compact(
            'products',
            'categories',
            'brands'
        ));
    }

    /**
     * Mostrar el carrito del cliente autenticado.
     */
    public function cart()
    {
        if (!Auth::guard('client')->check()) {
            return redirect()
                ->route('store.login')
                ->with('error', 'Tenés que iniciar sesión para ver tu carrito.');
        }

        $cart = Cart::with(['items.product.brand'])
            ->where('client_id', Auth::guard('client')->id())
            ->first();

        return view('store.cart', compact('cart'));
    }

    /**
     * Agregar un producto al carrito.
     */
    public function addToCart(Product $product)
    {
        if (!Auth::guard('client')->check()) {
            return redirect()
                ->route('store.login')
                ->with('error', 'Tenés que iniciar sesión para agregar productos al carrito.');
        }

        if ($product->stock <= 0) {
            return back()->with('error', 'Este producto no tiene stock disponible.');
        }

        $cart = Cart::firstOrCreate([
            'client_id' => Auth::guard('client')->id(),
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

        return back()->with('success', 'Producto agregado al carrito correctamente');
    }

    /**
     * Aumentar en una unidad la cantidad de un producto.
     */
    public function increaseCartItem(CartItem $cartItem)
    {
        $this->authorizeCartItem($cartItem);

        if ($cartItem->quantity >= $cartItem->product->stock) {
            return back()->with('error', 'No hay más stock disponible para este producto.');
        }

        $cartItem->increment('quantity');

        return back()->with('success', 'Cantidad actualizada.');
    }

    /**
     * Disminuir en una unidad la cantidad de un producto.
     */
    public function decreaseCartItem(CartItem $cartItem)
    {
        $this->authorizeCartItem($cartItem);

        if ($cartItem->quantity <= 1) {
            $cartItem->delete();

            return back()->with('success', 'Producto eliminado del carrito.');
        }

        $cartItem->decrement('quantity');

        return back()->with('success', 'Cantidad actualizada.');
    }

    /**
     * Eliminar un producto del carrito.
     */
    public function removeCartItem(CartItem $cartItem)
    {
        $this->authorizeCartItem($cartItem);

        $cartItem->delete();

        return back()->with('success', 'Producto eliminado del carrito.');
    }

    /**
     * Vaciar todo el carrito.
     */
    public function clearCart()
    {
        if (!Auth::guard('client')->check()) {
            return redirect()->route('store.login');
        }

        $cart = Cart::where('client_id', Auth::guard('client')->id())->first();

        if ($cart) {
            $cart->items()->delete();
        }

        return back()->with('success', 'El carrito fue vaciado.');
    }

    /**
     * Verificar que el ítem pertenezca al cliente autenticado.
     */
    private function authorizeCartItem(CartItem $cartItem): void
    {
        if (!Auth::guard('client')->check()) {
            abort(403);
        }

        $belongsToClient = $cartItem->cart()
            ->where('client_id', Auth::guard('client')->id())
            ->exists();

        abort_unless($belongsToClient, 403);
    }

    public function checkout(CheckoutRequest $request, StoreCheckout $checkout)
    {
        try {
            $order = $checkout->placeOrder($request->user('client'), $request->validated());
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('store.order.success', $order);
    }

        public function orderSuccess(Order $order)
        {
        if (
            !Auth::guard('client')->check() ||
            $order->client_id !== Auth::guard('client')->id()
        ) {
            abort(403);
        }

        $order->load('items.product.brand');

        return view('store.order-success', compact('order'));

        }


        public function invoice(Order $order)
        {
        if (
            !Auth::guard('client')->check() ||
            $order->client_id !== Auth::guard('client')->id()
        ) {
            abort(403);
        }

        $order->load([
            'client',
            'items.product.brand',
        ]);

        $pdf = Pdf::loadView('store.invoice', compact('order'))
            ->setPaper('a4');

        return $pdf->download(
            'factura-ballestech-pedido-' . $order->id . '.pdf'
        );
        }
        

        public function orders()
        {
            if (!Auth::guard('client')->check()) {
                return redirect()->route('store.login');
            }

            $orders = Order::with([
                    'items.product.brand',
                    'items.product.category'
                ])
                ->where('client_id', Auth::guard('client')->id())
                ->latest()
                ->paginate(10);

            return view('store.orders', compact('orders'));
        }

        public function show(Product $product)
        {
            abort_unless($product->is_active, 404);
            $product->loadCount('reviews')->loadAvg('reviews', 'rating');
            $reviews = $product->reviews()->with('client:id,name')->latest()->paginate(10);
            $client = Auth::guard('client')->user();
            $canReview = $client && $client->canReview($product)
                && !$product->reviews()->where('client_id', $client->id)->exists();

            $relatedProducts = Product::with('brand')
                ->withCount('reviews')
                ->withAvg('reviews', 'rating')
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->where('is_active', true)
                ->take(4)
                ->get();

            return view('store.product', compact('product', 'relatedProducts', 'reviews', 'canReview'));
        }

        public function orderDetail(Order $order)
        {
            if (!Auth::guard('client')->check()) {
                return redirect()->route('store.login');
            }

            if ($order->client_id !== Auth::guard('client')->id()) {
                abort(403);
            }

            $order->load([
                'items.product.brand',
                'items.product.category'
            ]);

            return view('store.order-detail', compact('order'));
        }

        public function dashboard()
        {
            if (!Auth::guard('client')->check()) {
                return redirect()->route('store.login');
            }

            $client = Auth::guard('client')->user();

            $ordersCount = Order::where('client_id', $client->id)->count();

            $favoritesCount = Favorite::where('client_id', $client->id)->count();

            $totalSpent = Order::where('client_id', $client->id)
                ->where('status', '!=', 'cancelado')
                ->sum('total');

            $lastOrder = Order::where('client_id', $client->id)
                ->latest()
                ->first();

            return view('store.dashboard', compact(
                'client',
                'ordersCount',
                'favoritesCount',
                'totalSpent',
                'lastOrder'
            ));
        }

}
