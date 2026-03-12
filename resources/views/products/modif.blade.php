@extends('layouts.app')

@section('title', 'Modifier le produit - AppStock')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <h1 class="mb-4">Modifier le Produit</h1>

    @if($errors->any())
        <div class="alert alert-danger" style="background-color: #fef2f2; color: #991b1b; border: 1px solid #fee2e2;">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group mb-4">
            <label class="form-label">Désignation du Produit</label>
            <input type="text" name="nom_produit" class="form-control" value="{{ old('nom_produit', $product->nom_produit) }}" style="width: 100%; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
        </div>

        <div class="form-group mb-4">
            <label class="form-label">Description détaillée</label>
            <textarea name="description" class="form-control" rows="3" style="width: 100%; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">{{ old('description', $product->description) }}</textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;" class="mb-4">
            <div class="form-group">
                <label class="form-label">Prix unitaire (FCFA)</label>
                <input type="number" step="0.01" name="prix_unitaires" class="form-control" value="{{ old('prix_unitaires', $product->prix_unitaires) }}" style="width: 100%; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
            </div>
            <div class="form-group">
                <label class="form-label">Quantité en Stock</label>
                <input type="number" name="quantite_stock" class="form-control" min="0" value="{{ old('quantite_stock', $product->quantite_stock) }}" style="width: 100%; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
            </div>
        </div>

        <div class="form-group mb-4">
            <label class="form-label">Catégorie</label>
            <select name="category_id" class="form-control" style="width: 100%; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
                <option value="">-- Choisir une catégorie --</option>
                @foreach($categories as $categorie)
                    <option value="{{ $categorie->id }}" {{ old('category_id', $product->category_id) == $categorie->id ? 'selected' : '' }}>
                        {{ $categorie->nom_categorie }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="action-links" style="margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">Mettre à jour le Produit</button>
            <a href="{{ route('products.liste') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
