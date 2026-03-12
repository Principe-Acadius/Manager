@extends('layouts.app')

@section('title', 'Rapport des ventes - AppStock')

@section('content')
<div class="card">
    <h1 class="mb-4">Rapport d'Activité</h1>
    <form method="GET" action="{{ route('ventes.rapport') }}" class="mb-4" style="background: #f8fafc; padding: 1.5rem; border-radius: var(--radius-md); border: 1px solid var(--border-light); display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: flex-end;">
        <div style="flex: 1; min-width: 180px;">
            <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Date de début</label>
            <input type="date" name="date_debut" class="form-control" value="{{ $dateDebutInput }}" style="width: 100%; padding: 0.6rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
        </div>
        <div style="flex: 1; min-width: 180px;">
            <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Date de fin</label>
            <input type="date" name="date_fin" class="form-control" value="{{ $dateFinInput }}" style="width: 100%; padding: 0.6rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
        </div>
        <div style="flex: 2; min-width: 250px;">
            <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Rechercher (Produit ou Catégorie)</label>
            <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Nom du produit ou de la catégorie..." style="width: 100%; padding: 0.6rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
        </div>
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <button type="submit" class="btn btn-primary" style="padding: 0.6rem 1.2rem;">Filtrer</button>
            <a href="{{ route('ventes.rapport') }}" class="btn btn-secondary" style="padding: 0.6rem 1.2rem;">Réinitialiser</a>
        </div>
    </form>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div style="padding: 1.5rem; background: #eff6ff; border-radius: var(--radius-md); border: 1px solid #dbeafe;">
            <span style="display: block; font-size: 0.875rem; color: #1e40af; font-weight: 600; text-transform: uppercase;">Période</span>
            @if($dateDebutInput && $dateFinInput)
                <span style="font-size: 1.125rem; font-weight: 700; color: #1e3a8a;">Du {{ \Carbon\Carbon::parse($dateDebutInput)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($dateFinInput)->format('d/m/Y') }}</span>
            @else
                <span style="font-size: 1.125rem; font-weight: 700; color: #1e3a8a;">Toutes les ventes</span>
            @endif
        </div>
        <div style="padding: 1.5rem; background: #f0fdf4; border-radius: var(--radius-md); border: 1px solid #dcfce7;">
            <span style="display: block; font-size: 0.875rem; color: #166534; font-weight: 600; text-transform: uppercase;">Articles Vendus</span>
            <span style="font-size: 1.5rem; font-weight: 700; color: #14532d;">{{ $totalQuantite }}</span>
        </div>
        <div style="padding: 1.5rem; background: #fefce8; border-radius: var(--radius-md); border: 1px solid #fef08a;">
            <span style="display: block; font-size: 0.875rem; color: #854d0e; font-weight: 600; text-transform: uppercase;">Chiffre d'Affaires Réalisés</span>
            <span style="font-size: 1.5rem; font-weight: 700; color: #713f12;">{{ number_format($totalMontant, 0, ',', ' ') }} FCFA</span>
        </div>
    </div>
    <div>
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 1rem; flex-wrap: wrap;">
            <h2 style="font-size: 1.25rem; margin: 0; color: var(--text-muted);">Journal Détaillé des Ventes</h2>
            <a href="{{ route('ventes.exportPdf', request()->all()) }}" class="btn btn-danger">Exporter en PDF</a>
        </div>
        <div class="table-wrapper">
            <table class="datatable">
                <thead>
                    <tr>
                        <th style="width: 40px; text-align: center;">#</th>
                        <th style="width: 150px;">Date de vente</th>
                        <th>Catégorie</th>
                        <th>Produit</th>
                        <th style="text-align: center;">Qté</th>
                        <th style="text-align: center;">Stock Actuel</th>
                        <th style="text-align: right;">Montant</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventesDetails as $vente)
                        <tr>
                            <td style="text-align: center; color: var(--text-muted); font-size: 0.8rem; font-weight: 600;">
                                {{ $ventesDetails->firstItem() + $loop->index }}
                            </td>
        
                            <td style="font-size: 0.85rem; color: var(--text-muted); font-weight: 500;">
                                {{ \Carbon\Carbon::parse($vente->date_vente)->format('d/m/Y') }}
                            </td>
                            <td><span style="font-size: 0.8rem; background: #f1f5f9; padding: 0.2rem 0.4rem; border-radius: 4px;">{{ $vente->categorie }}</span></td>
                            <td style="font-weight: 600;">{{ $vente->produit }}</td>
                            <td style="text-align: center;">{{ $vente->quantite_vendue }}</td>
                            <td style="text-align: center;">
                                <span style="background: {{ $vente->stock <= 5 ? '#fee2e2' : '#f0fdf4' }}; color: {{ $vente->stock <= 5 ? '#991b1b' : '#166534' }}; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                                    {{ $vente->stock }}
                                </span>
                            </td>
                            <td style="text-align: right; font-weight: 600;">{{ number_format($vente->montant_total, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center" style="padding: 3rem; color: var(--text-muted);">Aucune transaction détaillée pour cette période.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 1.5rem; display: flex; justify-content: flex-end; gap: 0.5rem;">
            @if($ventesDetails->onFirstPage())
                <span style="padding: 0.5rem 1.1rem; border-radius: var(--radius-md); border: 1px solid var(--border-light); background: #f1f5f9; color: #adb5bd; cursor: not-allowed; font-size: 0.875rem;">
                    ← Précédent
                </span>
            @else
                <a href="{{ $ventesDetails->appends(request()->query())->previousPageUrl() }}"
                   style="padding: 0.5rem 1.1rem; border-radius: var(--radius-md); border: 1px solid var(--border-light); background: #fff; color: var(--text-main); text-decoration: none; font-size: 0.875rem; font-weight: 500;">
                    ← Précédent
                </a>
            @endif

            @if($ventesDetails->hasMorePages())
                <a href="{{ $ventesDetails->appends(request()->query())->nextPageUrl() }}"
                   style="padding: 0.5rem 1.1rem; border-radius: var(--radius-md); border: 1px solid var(--border-light); background: #fff; color: var(--text-main); text-decoration: none; font-size: 0.875rem; font-weight: 500;">
                    Suivant →
                </a>
            @else
                <span style="padding: 0.5rem 1.1rem; border-radius: var(--radius-md); border: 1px solid var(--border-light); background: #f1f5f9; color: #adb5bd; cursor: not-allowed; font-size: 0.875rem;">
                    Suivant →
                </span>
            @endif
        </div>
    </div>

    <div style="margin-top: 2rem; display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <a href="{{ route('ventes.ajout') }}" class="btn btn-primary">Nouvelle vente</a>
    </div>
</div>
@endsection
