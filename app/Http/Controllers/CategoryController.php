<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    
    public function index()
    {
        $categories = Category::orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }


    public function create()
    {
        return view('categories.create');
    }

    public function store(\App\Http\Requests\SaveCategoryRequest $request)
    {

    Category::create([
        'name' => $request->name,
        'description' => $request->description,
        'image' => null,
        'is_active' => $request->has('is_active'),
    ]);

    return redirect()
        ->route('categories.index')
        ->with('success', 'Categoría creada correctamente.');
    }


    public function show(string $id)
    {
        //
    }


    public function edit(Category $category)
    {
    return view('categories.edit', compact('category'));
    }


    public function update(\App\Http\Requests\SaveCategoryRequest $request, Category $category)
    {

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'image' => null,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }


        public function destroy(Category $category)
        {
            $hasProducts = \App\Models\Product::where('category_id', $category->id)->exists()
                || $category->catalogProducts()->exists();

            if ($hasProducts) {
                return redirect()
                    ->route('categories.index')
                    ->with(
                        'error',
                        'No se puede eliminar esta categoría porque tiene productos asociados.'
                    );
            }

            $category->delete();

            return redirect()
                ->route('categories.index')
                ->with('success', 'Categoría eliminada correctamente.');
        }
}