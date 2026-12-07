<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductCategoryController extends Controller
{
    public function index()
    {
        $categories = ProductCategory::withCount('products')->orderBy('name')->get();
        return view('admin.pages.product-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.pages.product-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['name' => 'required|string|max:255|unique:product_categories']);
        $validated['slug'] = Str::slug($validated['name']);
        ProductCategory::create($validated);
        return redirect()->route('admin.product-categories.index')->with('success', 'Catégorie de produit créée avec succès.');
    }

    public function edit(ProductCategory $productCategory)
    {
        return view('admin.pages.product-categories.edit', ['category' => $productCategory]);
    }

    public function update(Request $request, ProductCategory $productCategory)
    {
        $validated = $request->validate(['name' => 'required|string|max:255|unique:product_categories,name,'.$productCategory->id]);
        $validated['slug'] = Str::slug($validated['name']);
        $productCategory->update($validated);
        return redirect()->route('admin.product-categories.index')->with('success', 'Catégorie de produit mise à jour.');
    }

    public function destroy(ProductCategory $productCategory)
    {
        if ($productCategory->products()->count() > 0) {
            return redirect()->route('admin.product-categories.index')->with('error', 'Impossible de supprimer, des produits sont liés à cette catégorie.');
        }
        $productCategory->delete();
        return redirect()->route('admin.product-categories.index')->with('success', 'Catégorie de produit supprimée.');
    }
}