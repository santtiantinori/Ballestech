<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Category;

class CatalogController extends Controller
{
    /**
     * Muestra el catálogo público.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $brand = $request->brand;
        $category = $request->category;

        $products = Product::with(['brand', 'category'])
            ->where('is_active', true)

            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('model', 'like', "%{$search}%")
                        ->orWhere('capacity', 'like', "%{$search}%")
                        ->orWhere('color', 'like', "%{$search}%")
                        ->orWhereHas('brand', function ($brandQuery) use ($search) {
                            $brandQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })

            ->when($brand, function ($query) use ($brand) {
                $query->where('brand_id', $brand);
            })

            ->when($category, function ($query) use ($category) {
                $query->where('category_id', $category);
            })

            ->orderBy('brand_id')
            ->orderBy('model')
            ->paginate(12)
            ->withQueryString();

        $brands = Brand::where('is_active', true)
            ->orderBy('name')
            ->get();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('store.catalog', compact(
            'products',
            'brands',
            'categories'
        ));
    }

    /**
     * Muestra el detalle de un producto.
     */
    public function show(Product $product)
    {
        abort_if(!$product->is_active, 404);

        return view('catalog.show', compact('product'));
    }
}