@extends('layouts.app')

@section('title', 'Analyse des données - AppStock')

@section('content')

<div class="card mb-4">
    <form method="GET" action="{{ route('ventes.accueil') }}" style="display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: flex-end;">
        <div style="flex: 1; min-width: 180px;">
            <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Date de début</label>
            <input type="date" name="date_debut" class="form-control" value="{{ $dateDebutInput }}"
                   style="width: 100%; padding: 0.6rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
        </div>
        <div style="flex: 1; min-width: 180px;">
            <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted);">Date de fin</label>
            <input type="date" name="date_fin" class="form-control" value="{{ $dateFinInput }}"
                   style="width: 100%; padding: 0.6rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" class="btn btn-primary" style="padding: 0.6rem 1.2rem;">Analyser</button>
            <a href="{{ route('ventes.accueil') }}" class="btn btn-secondary" style="padding: 0.6rem 1.2rem;">Réinitialiser</a>
        </div>
    </form>
</div>

<p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.9rem;">
    📅 Période analysée :
    <strong>{{ \Carbon\Carbon::parse($dateDebutInput)->format('d/m/Y') }}</strong>
    au
    <strong>{{ \Carbon\Carbon::parse($dateFinInput)->format('d/m/Y') }}</strong>
</p>

<div style="display: flex; gap: 20px; justify-content: space-between; flex-wrap: wrap; margin-bottom: 2rem;">
    <div style="flex: 1; min-width: 200px;">
        <div class="card">
            <div class="card-body text-center">
                <h5 style="color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; font-weight: 600;">Moyenne journalière</h5>
                <h3 style="color: #14532d; font-size: 1.5rem; font-weight: 700;">{{ number_format($moyenneJournaliere, 0, ',', ' ') }} FCFA</h3>
            </div>
        </div>
    </div>
    <div style="flex: 1; min-width: 200px;">
        <div class="card">
            <div class="card-body text-center">
                <h5 style="color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; font-weight: 600;">Chiffre d'affaires (période)</h5>
                <h3 style="color: #1e3a8a; font-size: 1.5rem; font-weight: 700;">{{ number_format($chiffreAffaires, 0, ',', ' ') }} FCFA</h3>
            </div>
        </div>
    </div>
    <div style="flex: 1; min-width: 200px;">
        <div class="card">
            <div class="card-body text-center">
                <h5 style="color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; font-weight: 600;">Nombre de ventes</h5>
                <h3 style="color: #713f12; font-size: 1.5rem; font-weight: 700;">{{ $nombreVentes }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 2rem; padding: 1.5rem;">
    <h4 style="margin-bottom: 1rem; color: var(--text-muted);">Évolution des ventes</h4>
    <canvas id="ventesChart" style="max-height: 300px;"></canvas>
</div>

<div style="display: flex; gap: 2rem; flex-wrap: wrap; margin-bottom: 2rem;">

    <div class="card" style="flex: 1; min-width: 280px; padding: 1.5rem;">
        <h4 style="margin-bottom: 1rem; color: var(--text-muted);">Produits les plus vendus</h4>
        <div style="width: 100%; max-width: 300px; height: 300px; margin: auto;">
            <canvas id="produitsChart"></canvas>
        </div>
    </div>

    <div class="card" style="flex: 1; min-width: 280px; padding: 1.5rem;">
        <h4 style="margin-bottom: 1rem; color: var(--text-muted);">⚠️ Stocks faibles</h4>
        <table class="table" style="width: 100%;">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th style="text-align: center;">Stock</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stocks as $stock)
                    <tr>
                        <td>{{ $stock->nom_produit }}</td>
                        <td style="text-align: center;">
                            <span style="background: #fee2e2; color: #991b1b; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                                {{ $stock->quantite_stock }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" style="text-align: center; color: var(--text-muted); padding: 1rem;">
                            ✅ Aucun stock critique
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const dates  = @json($ventesEvolution->pluck('date'));
    const totaux = @json($ventesEvolution->pluck('total'));

    new Chart(document.getElementById('ventesChart'), {
        type: 'line',
        data: {
            labels: dates,
            datasets: [{
                label: 'Ventes (FCFA)',
                data: totaux,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.08)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#2563eb'
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { callback: v => v.toLocaleString('fr-FR') + ' F' } }
            }
        }
    });

    const produits  = @json($topProduits->pluck('nom_produit'));
    const quantites = @json($topProduits->pluck('total'));

    new Chart(document.getElementById('produitsChart'), {
        type: 'pie',
        data: {
            labels: produits,
            datasets: [{
                label: 'Produits vendus',
                data: quantites,
                backgroundColor: ['#4CAF50', '#2196F3', '#FFC107', '#FF5722', '#9C27B0'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>

@endsection

