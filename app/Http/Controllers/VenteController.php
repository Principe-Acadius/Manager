<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Vente;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;

class VenteController extends Controller
{
    public function ajout()
    {
        $products = Product::with('category')->where('quantite_stock', '>', 0)->orderBy('nom_produit')->get();
        return view('ventes.ajout', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'      => 'required|exists:products,id',
            'quantite_vendue' => 'required|integer|min:1',
            'date_vente'      => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);
            $quantiteVendue = (int) $validated['quantite_vendue'];

            if ($quantiteVendue > $product->quantite_stock) {
                throw ValidationException::withMessages([
                    'quantite_vendue' => 'Stock insuffisant. Stock actuel: ' . $product->quantite_stock,
                ]);
            }

            $prixUnitaire = (float) $product->prix_unitaires;
            $montantTotal = $quantiteVendue * $prixUnitaire;

            Vente::create([
                'product_id'      => $product->id,
                'quantite_vendue' => $quantiteVendue,
                'prix_unitaire'   => $prixUnitaire,
                'montant_total'   => $montantTotal,
                'date_vente'      => $validated['date_vente'],
            ]);

            $product->decrement('quantite_stock', $quantiteVendue);
        });

        return redirect()->route('ventes.ajout')->with('success', 'La vente a été enregistrée avec succès. Le stock a été mis à jour.');
    }

    public function rapport(Request $request)
    {
        $request->validate([
            'date_debut' => 'nullable|date',
            'date_fin'   => 'nullable|date|after_or_equal:date_debut',
            'search'     => 'nullable|string|max:255',
        ]);

        $dateDebutInput = $request->input('date_debut');
        $dateFinInput   = $request->input('date_fin');
        $search         = $request->input('search');

        $query = Vente::query()
            ->join('products', 'ventes.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->when($dateDebutInput, function ($query) use ($dateDebutInput) {
                return $query->whereDate('date_vente', '>=', $dateDebutInput);
            })
            ->when($dateFinInput, function ($query) use ($dateFinInput) {
                return $query->whereDate('date_vente', '<=', $dateFinInput);
            })
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('products.nom_produit', 'like', "%{$search}%")
                      ->orWhere('categories.nom_categorie', 'like', "%{$search}%");
                });
            });

        $totalQuantite = (int)   (clone $query)->sum('ventes.quantite_vendue');
        $totalMontant  = (float) (clone $query)->sum('ventes.montant_total');

        $ventesDetails = $query
            ->select('ventes.*', 'products.nom_produit as produit', 'categories.nom_categorie as categorie', 'products.quantite_stock as stock')
            ->orderBy('ventes.date_vente', 'desc')
            ->paginate(10);

        return view('ventes.rapport', compact(
            'ventesDetails',
            'dateDebutInput',
            'dateFinInput',
            'search',
            'totalQuantite',
            'totalMontant'
        ));
    }

    public function exportPdf(Request $request)
    {
        $dateDebutInput = $request->input('date_debut');
        $dateFinInput   = $request->input('date_fin');
        $search         = $request->input('search');

        $ventesDetails = Vente::query()
            ->join('products', 'ventes.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->when($dateDebutInput, function ($query) use ($dateDebutInput) {
                return $query->whereDate('date_vente', '>=', $dateDebutInput);
            })
            ->when($dateFinInput, function ($query) use ($dateFinInput) {
                return $query->whereDate('date_vente', '<=', $dateFinInput);
            })
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('products.nom_produit', 'like', "%{$search}%")
                      ->orWhere('categories.nom_categorie', 'like', "%{$search}%");
                });
            })
            ->select('ventes.*', 'products.nom_produit as produit', 'categories.nom_categorie as categorie', 'products.quantite_stock as stock')
            ->orderBy('ventes.date_vente', 'desc')
            ->get();

        $totalQuantite = (int)   $ventesDetails->sum('quantite_vendue');
        $totalMontant  = (float) $ventesDetails->sum('montant_total');

        $dateDebut = $dateDebutInput ? Carbon::parse($dateDebutInput) : Carbon::today();
        $dateFin   = $dateFinInput   ? Carbon::parse($dateFinInput)   : Carbon::today();

        $pdf = Pdf::loadView('ventes.pdf', compact(
            'ventesDetails', 'dateDebut', 'dateFin', 'totalQuantite', 'totalMontant'
        ));

        return $pdf->download('Rapport_Ventes_' . now()->format('d_m_Y') . '.pdf');
    }

}
