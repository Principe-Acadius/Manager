<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function liste(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        $categoryId = $request->input('category_id');

        $products = Product::with('category')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subQuery) use ($q) {
                    $subQuery->where('nom_produit', 'like', '%' . $q . '%')
                        ->orWhere('description', 'like', '%' . $q . '%')
                        ->orWhereHas('category', function ($categoryQuery) use ($q) {
                            $categoryQuery->where('nom_categorie', 'like', '%' . $q . '%');
                        });
                });
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->orderBy('nom_produit')
            ->get();

        $categories = Category::orderBy('nom_categorie')->get();

        return view('products.liste', compact('products', 'categories', 'q', 'categoryId'));
    }

    public function ajout()
    {
        $categories = Category::all();
        return view('products.ajout', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_produit'    => 'required|string|max:255',
            'description'    => 'required|string',
            'prix_unitaires' => 'required|numeric|min:0',
            'quantite_stock' => 'required|integer|min:0',
            'category_id'    => 'required|exists:categories,id',
        ]);

        Product::create($request->only(
            'nom_produit',
            'description',
            'prix_unitaires',
            'quantite_stock',
            'category_id'
        ));

        return redirect()->route('products.liste')->with('success', 'Produit ajouté avec succès.');
    }

    public function modif(Product $product)
    {
        $categories = Category::all();
        return view('products.modif', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nom_produit'    => 'required|string|max:255',
            'description'    => 'required|string',
            'prix_unitaires' => 'required|numeric|min:0',
            'quantite_stock' => 'required|integer|min:0',
            'category_id'    => 'required|exists:categories,id',
        ]);

        $product->update($request->only(
            'nom_produit',
            'description',
            'prix_unitaires',
            'quantite_stock',
            'category_id'
        ));

        return redirect()->route('products.liste')->with('success', 'Produit modifié avec succès.');
    }

    public function supprimer(Product $product)
    {
        $product->delete();
        return redirect()->route('products.liste')->with('success', 'Produit supprimé avec succès.');
    }
}
