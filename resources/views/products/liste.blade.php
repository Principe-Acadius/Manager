@extends('layouts.app')

@section('title', 'Liste des produits - AppStock')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Inventaire des Produits</h1>
        <a href="{{ route('products.ajout') }}" class="btn btn-primary">+ Nouveau Produit</a>
    </div>

    <form method="GET" action="{{ route('products.liste') }}" class="mb-4" style="display: flex; gap: 1rem;">
        <input type="text" name="q" class="form-control" placeholder="Rechercher par nom, description ou catégorie..." value="{{ $q ?? '' }}" style="flex: 1; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
        <button type="submit" class="btn btn-secondary">Rechercher</button>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Nom du Produit</th>
                    <th>Description</th>
                    <th style="text-align: right;">Prix Unit.</th>
                    <th style="text-align: center;">Stock</th>
                    <th>Catégorie</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td style="color: var(--text-muted); font-size: 0.8rem;">{{ $product->id }}</td>
                        <td style="font-weight: 600;">{{ $product->nom_produit }}</td>
                        <td style="color: var(--text-muted); font-size: 0.875rem;">{{ $product->description }}</td>
                        <td style="text-align: right; font-weight: 500;">{{ number_format($product->prix_unitaires, 0, ',', ' ') }} FCFA</td>
                        <td style="text-align: center;">
                            @if($product->quantite_stock > 10)
                                <span style="padding: 0.25rem 0.75rem; background: #f0fdf4; color: #166534; border-radius: 2rem; font-size: 0.75rem; font-weight: 700;">{{ $product->quantite_stock }}</span>
                            @elseif($product->quantite_stock > 0)
                                <span style="padding: 0.25rem 0.75rem; background: #fffbeb; color: #92400e; border-radius: 2rem; font-size: 0.75rem; font-weight: 700;">{{ $product->quantite_stock }} (Faible)</span>
                            @else
                                <span style="padding: 0.25rem 0.75rem; background: #fef2f2; color: #991b1b; border-radius: 2rem; font-size: 0.75rem; font-weight: 700;">Rupture</span>
                            @endif
                        </td>
                        <td>
                            <span style="font-size: 0.875rem; background: #f1f5f9; padding: 0.2rem 0.5rem; border-radius: 4px;">{{ $product->category->nom_categorie ?? 'Général' }}</span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                <a href="{{ route('products.modif', $product->id) }}" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.75rem;">Modifier</a>
                                <form action="{{ route('products.supprimer', $product->id) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn" style="padding: 0.4rem 0.8rem; font-size: 0.75rem; border: 1px solid #fee2e2; color: #dc2626; background: #fff;" onclick="return confirm('Supprimer ce produit ?')">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center" style="padding: 3rem; color: var(--text-muted);">Aucun produit trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
