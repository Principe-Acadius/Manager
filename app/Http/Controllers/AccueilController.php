<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Vente;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AccueilController extends Controller
{
    public function index(Request $request)
    {
        $dateDebutInput = $request->input('date_debut', Carbon::today()->startOfMonth()->toDateString());
        $dateFinInput   = $request->input('date_fin',   Carbon::today()->toDateString());

        $dateDebut = Carbon::parse($dateDebutInput)->startOfDay();
        $dateFin   = Carbon::parse($dateFinInput)->endOfDay();

        $chiffreAffaires = Vente::whereDate('date_vente', '>=', $dateDebutInput)
            ->whereDate('date_vente', '<=', $dateFinInput)
            ->sum('montant_total');

        $jours = max(1, Carbon::parse($dateDebutInput)->diffInDays(Carbon::parse($dateFinInput)) + 1);
        $moyenneJournaliere = $chiffreAffaires / $jours;

        $nombreVentes = Vente::whereDate('date_vente', '>=', $dateDebutInput)
            ->whereDate('date_vente', '<=', $dateFinInput)
            ->count();

        $ventesEvolution = Vente::select(
                DB::raw('DATE(date_vente) as date'),
                DB::raw('SUM(montant_total) as total')
            )
            ->whereDate('date_vente', '>=', $dateDebutInput)
            ->whereDate('date_vente', '<=', $dateFinInput)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topProduits = Vente::join('products', 'ventes.product_id', '=', 'products.id')
            ->select('products.nom_produit', DB::raw('SUM(ventes.quantite_vendue) as total'))
            ->whereDate('ventes.date_vente', '>=', $dateDebutInput)
            ->whereDate('ventes.date_vente', '<=', $dateFinInput)
            ->groupBy('products.nom_produit')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $stocks = Product::select('nom_produit', 'quantite_stock')
            ->where('quantite_stock', '<=', 5)
            ->orderBy('quantite_stock')
            ->get();

        return view('ventes.accueil', compact(
            'moyenneJournaliere',
            'chiffreAffaires',
            'nombreVentes',
            'ventesEvolution',
            'topProduits',
            'stocks',
            'dateDebutInput',
            'dateFinInput'
        ));
    }
}