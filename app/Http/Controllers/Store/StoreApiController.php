<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreApiController extends Controller
{
    public function index()
    {
        return Product::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->select(['id', 'model', 'description', 'sale_price', 'stock', 'image'])
            ->orderBy('id')
            ->paginate(12);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active && $product->stock > 0, 404);

        return response()->json($product->only(['id', 'model', 'description', 'sale_price', 'stock', 'image']));
    }

    public function orders(Request $request)
    {
        return $request->user('client')->orders()
            ->select(['id', 'status', 'total', 'carrier', 'tracking_number', 'created_at'])
            ->latest('id')
            ->paginate(12);
    }
}
