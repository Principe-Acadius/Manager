@extends('layouts.app')

@section('title', 'Enregistrer une vente - AppStock')

@section('content')
<div class="card">
    <h1 class="mb-4">Nouvelle Vente</h1>

    @if($errors->any())
        <div class="alert alert-danger" style="background-color: #fef2f2; color: #991b1b; border: 1px solid #fee2e2;">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ventes.store') }}" method="POST">
        @csrf

        <div class="form-group mb-4">
            <label class="form-label">Sélectionner le Produit</label>
            <select name="product_id" id="product_id" class="form-control" required style="width: 100%; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
                <option value=""> Choisir un produit </option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}"
                            data-prix="{{ $product->prix_unitaires }}"
                            {{ old('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->nom_produit }} (En stock: {{ $product->quantite_stock }}) — {{ $product->category->nom_categorie ?? 'Général' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-4">
            <label class="form-label">Quantité à vendre</label>
            <input type="number" name="quantite_vendue" id="quantite_vendue" class="form-control" min="1" value="{{ old('quantite_vendue') }}" required style="width: 100%; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
        </div>

        <div id="bloc-prix" style="display: none; background: #f0fdf4; border: 1px solid #dcfce7; border-radius: var(--radius-md); padding: 1.25rem; margin-bottom: 1.5rem;">
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <span style="font-size: 0.8rem; color: #166534; font-weight: 600; text-transform: uppercase;">Prix unitaire</span><br>
                    <span id="prix-unitaire" style="font-size: 1.25rem; font-weight: 700; color: #14532d;">—</span>
                </div>
                <div style="text-align: right;">
                    <span style="font-size: 0.8rem; color: #166534; font-weight: 600; text-transform: uppercase;">Montant total</span><br>
                    <span id="montant-total" style="font-size: 1.25rem; font-weight: 700; color: #14532d;">—</span>
                </div>
            </div>
        </div>

        <div class="form-group mb-4">
            <label class="form-label">Date de la transaction</label>
            <input type="date" name="date_vente" class="form-control" value="{{ old('date_vente', now()->toDateString()) }}" required style="width: 100%; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
        </div>

        <div class="action-links" style="margin-top: 2.5rem;">
            <button type="submit" class="btn btn-primary">Confirmer la vente</button>
            <a href="{{ route('ventes.rapport') }}" class="btn btn-secondary">Consulter les rapports</a>
        </div>
    </form>
</div>

<script>
    const selectProduit  = document.getElementById('product_id');
    const inputQuantite  = document.getElementById('quantite_vendue');
    const blocPrix       = document.getElementById('bloc-prix');
    const spanUnitaire   = document.getElementById('prix-unitaire');
    const spanTotal      = document.getElementById('montant-total');

    function formaterFCFA(montant) {
        return montant.toLocaleString('fr-FR', { minimumFractionDigits: 0 }) + ' FCFA';
    }

    function mettreAJourPrix() {
        const optionSelectionnee = selectProduit.options[selectProduit.selectedIndex];
        const prix    = parseFloat(optionSelectionnee.dataset.prix);
        const quantite = parseInt(inputQuantite.value) || 0;

        if (!prix || isNaN(prix)) {
            blocPrix.style.display = 'none';
            return;
        }

        blocPrix.style.display = 'block';
        spanUnitaire.textContent = formaterFCFA(prix);
        spanTotal.textContent    = quantite > 0 ? formaterFCFA(prix * quantite) : '—';
    }

    selectProduit.addEventListener('change', mettreAJourPrix);

    inputQuantite.addEventListener('input', mettreAJourPrix);
</script>

@endsection