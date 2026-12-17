<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $products = Product::with(['brand', 'category'])
            ->when($search, function ($query, $search) {
                $query->where('model', 'like', '%' . $search . '%')
                    ->orWhere('capacity', 'like', '%' . $search . '%')
                    ->orWhere('color', 'like', '%' . $search . '%')
                    ->orWhere('imei', 'like', '%' . $search . '%')
                    ->orWhereHas('brand', function ($brandQuery) use ($search) {
                        $brandQuery->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', '%' . $search . '%');
                    });
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $brands = Brand::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('products.create', compact('categories', 'brands'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($data) {
            $product = Product::create($data);
            $product->categories()->sync([$product->category_id, ...($data['additional_categories'] ?? [])]);
        });

        return redirect()
            ->route('products.index')
            ->with('success', 'Producto creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $brands = Brand::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();

        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $data['image'] = $request->file('image')
            ->store('products', 'public');
    }

        \Illuminate\Support\Facades\DB::transaction(function () use ($data, $product) {
            $product->update($data);
            $product->categories()->sync([$product->category_id, ...($data['additional_categories'] ?? [])]);
        });

        return redirect()
            ->route('products.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product)
    {
        // Si el producto ya fue vendido, no lo borramos:
        // lo desactivamos para conservar el historial.
        $wasSold = \App\Models\OrderItem::where('product_id', $product->id)->exists();

        if ($wasSold) {

            $product->update([
                'is_active' => false,
            ]);

            return redirect()
                ->route('products.index')
                ->with(
                    'success',
                    'El producto tenía ventas registradas, por lo tanto fue desactivado para conservar el historial.'
                );
        }

        // Si nunca fue vendido, sí podemos eliminarlo.
        if ($product->image) {
            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
    
}