<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function store(Product $product)
    {
        if (!Auth::guard('client')->check()) {
            return response()->json([
                'message' => 'Tenés que iniciar sesión.'
            ], 401);
        }

        Favorite::firstOrCreate([
            'client_id' => Auth::guard('client')->id(),
            'product_id' => $product->id,
        ]);

        return response()->json([
            'success' => true,
            'favorite' => true,
        ]);
    }

    public function destroy(Product $product)
    {
        if (!Auth::guard('client')->check()) {
            return response()->json([
                'message' => 'Tenés que iniciar sesión.'
            ], 401);
        }

        Favorite::where('client_id', Auth::guard('client')->id())
            ->where('product_id', $product->id)
            ->delete();

        return response()->json([
            'success' => true,
            'favorite' => false,
        ]);
    }

    public function index()
    {
        if (!Auth::guard('client')->check()) {
            return redirect()->route('store.login');
        }

        $client = Auth::guard('client')->user();

        $products = $client->favoriteProducts()
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->with(['brand', 'category'])
            ->latest('favorites.created_at')
            ->paginate(12);

        return view('store.favorites', compact('products'));
}

}