<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function liste(Request $request)
    {
        $q = trim((string) $request->input('q', ''));

        $categories = Category::query()->when($q !== '', function ($query) use ($q) {
                $query->where('nom_categorie', 'like', '%' . $q . '%');
            })->orderBy('nom_categorie')->get();

        return view('categories.liste', compact('categories', 'q'));
    }

    
    public function ajout()
    {
        return view('categories.ajout');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_categorie' => 'required|string|max:255|unique:categories,nom_categorie',
        ]);

        Category::create([
            'nom_categorie' => $request->nom_categorie,
        ]);

        return redirect()->route('categories.liste')->with('success', 'Catégorie ajoutée avec succès.');
    }

    public function modif(Category $category)
    {
        return view('categories.modif', compact('category'));
    }
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'nom_categorie' => 'required|string|max:255|unique:categories,nom_categorie,' . $category->id,
        ]);

        $category->update([
            'nom_categorie' => $request->nom_categorie,
        ]);

        return redirect()->route('categories.liste')->with('success', 'Catégorie modifiée avec succès.');
    }

    public function destroy(Request $request, Category $category)
    {
        $expectedName = $category->nom_categorie;

        if ($request->input('confirm_name') !== $expectedName) {
            return redirect()->route('categories.liste')
                ->with('error', 'Le nom saisi ne correspond pas. La suppression a été annulée.');
        }

        $category->products()->delete();
        $category->delete();

        return redirect()->route('categories.liste')
            ->with('success', 'La catégorie "' . $expectedName . '" et ses éventuels produits ont été supprimés avec succès.');
    }

}
