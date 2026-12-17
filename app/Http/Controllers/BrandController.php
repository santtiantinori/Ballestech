<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveBrandRequest;


use App\Models\Brand;

class BrandController extends Controller
{

    public function index()
    {
        $brands = Brand::orderBy('name')->get();

        return view('brands.index', compact('brands'));
    }


    public function create()
    {
        return view('brands.create');

    }


   public function store(SaveBrandRequest $request)
    {

    Brand::create([
        'name' => $request->name,
        'logo' => $request->logo,
        'is_active' => $request->has('is_active'),
    ]);

    return redirect()
        ->route('brands.index')
        ->with('success', 'Marca creada correctamente.');
    }


    public function show(string $id)
    {
        //
    }


   public function edit(Brand $brand)
{
    return view('brands.edit', compact('brand'));
}

    public function update(SaveBrandRequest $request, Brand $brand)
    {

        $brand->update([
            'name' => $request->name,
            'logo' => $request->logo,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
            ->route('brands.index')
            ->with('success', 'Marca actualizada correctamente.');
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();

        return redirect()
            ->route('brands.index')
            ->with('success', 'Marca eliminada correctamente.');
    }
}
