<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport des Ventes</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.4; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; }
        .brand { font-size: 24px; font-weight: bold; color: #4f46e5; }
        .title { font-size: 18px; margin-top: 5px; }
        .info { margin-bottom: 20px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 10px; text-align: left; font-size: 13px; }
        td { border: 1px solid #e2e8f0; padding: 10px; font-size: 12px; }
        .totals { background-color: #f1f5f9; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">AppStock</div>
        <div class="title">Rapport d'Activité des Ventes</div>
    </div>

    <div class="info">
        <strong>Période :</strong> Du {{ $dateDebut->format('d/m/Y') }} au {{ $dateFin->format('d/m/Y') }}<br>
        <strong>Généré le :</strong> {{ now()->format('d/m/Y à H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Date & Heure</th>
                <th>Catégorie</th>
                <th>Produit</th>
                <th class="text-center">Qté</th>
                <th class="text-center">Stock</th>
                <th class="text-right">Montant</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ventesDetails as $vente)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($vente->created_at)->format('d/m/Y H:i') }}</td>
                    <td>{{ $vente->categorie }}</td>
                    <td>{{ $vente->produit }}</td>
                    <td class="text-center">{{ $vente->quantite_vendue }}</td>
                    <td class="text-center">{{ $vente->stock }}</td>
                    <td class="text-right">{{ number_format($vente->montant_total, 0, ',', ' ') }} FCFA</td>
                </tr>
            @endforeach
            <tr class="totals">
                <td colspan="4">TOTAL GLOBAL</td>
                <td class="text-center">{{ $totalQuantite }}</td>
                <td class="text-right">{{ number_format($totalMontant, 0, ',', ' ') }} FCFA</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Document généré automatiquement par AppStock - Logiciel de gestion de stock
    </div>
</body>
</html>
