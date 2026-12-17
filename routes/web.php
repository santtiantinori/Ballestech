<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Store\ClientAuthController;
use App\Http\Controllers\Store\ClientPasswordController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Client;
use App\Models\Order;
use App\Models\OrderItem;
use App\Http\Controllers\Store\StoreController;
use App\Http\Controllers\Store\FavoriteController;

/*
|--------------------------------------------------------------------------
| Inicio
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Catálogo
|--------------------------------------------------------------------------
*/

Route::get('/catalogo', [CatalogController::class, 'index'])
    ->name('catalog.index');

Route::get('/catalogo/{product}', [CatalogController::class, 'show'])
    ->name('catalog.show');

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $productCount = Product::count();
    $brandCount = Brand::count();
    $categoryCount = Category::count();
    $clientCount = Client::count();

    $orderCount = Order::count();

    $totalRevenue = Order::where('status', 'pagado')
        ->sum('total');

    $totalProfit = OrderItem::join(
            'products',
            'products.id',
            '=',
            'order_items.product_id'
        )
        ->selectRaw(
            'SUM((order_items.unit_price - products.purchase_price) * order_items.quantity) as profit'
        )
        ->value('profit') ?? 0;

    $productsSold = OrderItem::sum('quantity');

    $outOfStockCount = Product::where('stock', '<=', 0)->count();

    $lowStockCount = Product::where('stock', '>', 0)
    ->where('stock', '<=', 5)
    ->count();

    $lowStockProducts = Product::with('brand')
    ->where('stock', '<=', 5)
    ->orderBy('stock')
    ->limit(5)
    ->get();

    $lastOrder = Order::with('client')
        ->latest()
        ->first();

    /*
    |--------------------------------------------------------------------------
    | Productos más vendidos
    |--------------------------------------------------------------------------
    */

    $topProducts = Product::query()
        ->join('order_items', 'products.id', '=', 'order_items.product_id')
        ->join('brands', 'products.brand_id', '=', 'brands.id')
        ->select(
            'products.id',
            'products.model',
            'brands.name as brand_name',
            DB::raw('SUM(order_items.quantity) as total_sold')
        )
        ->groupBy(
            'products.id',
            'products.model',
            'brands.name'
        )
        ->orderByDesc('total_sold')
        ->limit(5)
        ->get();

    /*
    |--------------------------------------------------------------------------
    | Datos para el gráfico
    |--------------------------------------------------------------------------
    */

    $salesChartLabels = $topProducts
        ->map(function ($product) {
            return $product->brand_name . ' ' . $product->model;
        })
        ->values();

    $salesChartData = $topProducts
        ->map(function ($product) {
            return (int) $product->total_sold;
        })
        ->values();

    return view('dashboard', compact(
        'productCount',
        'totalProfit',
        'brandCount',
        'categoryCount',
        'clientCount',
        'orderCount',
        'totalRevenue',
        'productsSold',
        'lastOrder',
        'topProducts',
        'salesChartLabels',
        'salesChartData',
        'outOfStockCount',
        'lowStockCount',
        'lowStockProducts'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Rutas para usuarios autenticados
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Perfil
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [\App\Http\Controllers\InternalProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [\App\Http\Controllers\InternalProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [\App\Http\Controllers\InternalProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Carrito
    |--------------------------------------------------------------------------
    */

    Route::get('/carrito', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/carrito/agregar/{product}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::patch('/carrito/{cartItem}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/carrito/{cartItem}', [CartController::class, 'remove'])
        ->name('cart.remove');

    Route::delete('/carrito', [CartController::class, 'clear'])
        ->name('cart.clear');

    Route::get('/carrito/confirmar', [CartController::class, 'confirm'])
        ->name('cart.confirm');

    Route::post('/carrito/checkout', [CartController::class, 'checkout'])
        ->name('cart.checkout');

    /*
    |--------------------------------------------------------------------------
    | Órdenes
    |--------------------------------------------------------------------------
    */

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/export/excel', [OrderController::class, 'export'])
    ->name('orders.export');

    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])
        ->name('orders.invoice');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

        Route::patch(
        '/orders/{order}/status',
        [OrderController::class,'updateStatus']
        )->middleware('admin')->name('orders.status');

    /*
    |--------------------------------------------------------------------------
    | Administración
    |--------------------------------------------------------------------------
    */

    Route::middleware('admin')->group(function () {

        Route::resource('categories', CategoryController::class);

        Route::resource('brands', BrandController::class);

        Route::resource('products', ProductController::class);

        Route::resource('clients', ClientController::class);

        Route::resource('users', UserController::class)->except('show');

    });

});


        Route::prefix('tienda')->group(function () {

            Route::get('/', function () {
                return view('store.home');
            })->name('store.home');

            Route::get('/catalogo', [StoreController::class, 'catalog'])
                ->name('store.catalog');



            Route::get('/carrito', [StoreController::class, 'cart'])
                ->middleware('auth:client')->name('store.cart');

            Route::post('/carrito/agregar/{product}', [StoreController::class, 'addToCart'])
                ->middleware('auth:client')->name('store.cart.add');

            Route::patch('/carrito/items/{cartItem}/aumentar', [StoreController::class, 'increaseCartItem'])
                ->middleware('auth:client')->name('store.cart.increase');

            Route::patch('/carrito/items/{cartItem}/disminuir', [StoreController::class, 'decreaseCartItem'])
                ->middleware('auth:client')->name('store.cart.decrease');

            Route::delete('/carrito/items/{cartItem}', [StoreController::class, 'removeCartItem'])
                ->middleware('auth:client')->name('store.cart.remove');

            Route::delete('/carrito', [StoreController::class, 'clearCart'])
                ->middleware('auth:client')->name('store.cart.clear');

            Route::post('/checkout', [StoreController::class, 'checkout'])
                ->middleware('auth:client')->name('store.checkout');

            Route::get('/compra-confirmada/{order}', [StoreController::class, 'orderSuccess'])
                ->middleware('auth:client')->name('store.order.success');

                

            Route::get('/login', [ClientAuthController::class, 'loginForm'])
                ->name('store.login');

            Route::post('/login', [ClientAuthController::class, 'login'])
                ->name('store.login.submit');

            Route::controller(ClientPasswordController::class)->group(function () {
                Route::get('/olvide-mi-contrasena', 'request')->name('store.password.request');
                Route::post('/olvide-mi-contrasena', 'email')->middleware('throttle:6,1')->name('store.password.email');
                Route::get('/restablecer-contrasena/{token}', 'edit')->name('store.password.reset');
                Route::post('/restablecer-contrasena', 'update')->middleware('throttle:6,1')->name('store.password.update');
            });

            Route::get('/registro', [ClientAuthController::class, 'registerForm'])
                ->name('store.register');

            Route::post('/registro', [ClientAuthController::class, 'register'])
                ->name('store.register.submit');

            Route::post('/logout', [ClientAuthController::class, 'logout'])
                ->middleware('auth:client')->name('store.logout');



            Route::get('/pedidos/{order}/factura', [StoreController::class, 'invoice'])
            ->middleware('auth:client')->name('store.order.invoice');
            
            Route::get('/pedidos', [StoreController::class, 'orders'])
            ->middleware('auth:client')->name('store.orders');

            Route::get('/pedidos/{order}', [StoreController::class, 'orderDetail'])
            ->middleware('auth:client')->name('store.order.detail');

            Route::get('/producto/{product}', [StoreController::class, 'show'])
            ->name('store.product.show');
            Route::post('/producto/{product}/resenas', [\App\Http\Controllers\Store\ReviewController::class, 'store'])
                ->middleware('auth:client')
                ->name('store.reviews.store');



            Route::post('/favoritos/{product}', [FavoriteController::class, 'store'])
            ->middleware('auth:client')->name('store.favorites.store');

            Route::delete('/favoritos/{product}', [FavoriteController::class, 'destroy'])
            ->middleware('auth:client')->name('store.favorites.destroy');

            Route::get('/favoritos', [FavoriteController::class, 'index'])
            ->middleware('auth:client')->name('store.favorites.index');



            Route::get('/perfil', [ProfileController::class, 'edit'])
            ->middleware('auth:client')->name('store.profile');

            Route::patch('/perfil', [ProfileController::class, 'update'])
            ->middleware('auth:client')->name('store.profile.update');

            Route::patch('/perfil/password', [ProfileController::class, 'updatePassword'])
            ->middleware('auth:client')->name('store.profile.password');


            Route::get('/mi-cuenta', [StoreController::class, 'dashboard'])
            ->middleware('auth:client')->name('store.dashboard');

        });

Route::prefix('api')->controller(\App\Http\Controllers\Store\StoreApiController::class)->group(function () {
    Route::get('/products', 'index');
    Route::get('/products/{product}', 'show');
    Route::get('/orders', 'orders')->middleware('auth:client');
});

require __DIR__.'/auth.php';
