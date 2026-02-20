<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Vente;
use App\Models\Ravitaillement;
use App\Models\Produit;

class DashboardController extends Controller
{
    public function index()
    {
        /* =======================
         * DATES
         * ======================= */
        $today = now()->toDateString();
        $month = now()->month;
        $year = now()->year;

        /* =======================
         * CARTES STATISTIQUES
         * ======================= */

        // Ventes du jour
        $ventesJour = Vente::whereDate('date_vente', $today)
            ->sum('total');

        // Ventes du mois
        $ventesMois = Vente::whereMonth('date_vente', $month)
            ->whereYear('date_vente', $year)
            ->sum('total');

        // Montant encaissé aujourd’hui
        $encaisseJour = Vente::whereDate('date_vente', $today)
            ->withSum('paiements', 'montant')
            ->get()
            ->sum('paiements_sum_montant');

        // Total crédits en cours
        $totalCredits = Vente::whereIn('statut_paiement', ['credit', 'partielle'])
        ->get()
        ->sum(fn ($v) => $v->reste_a_payer);

        // Nombre de ventes à crédit (remplace nbCréanciers)
        $nbVentesCredit = Vente::whereIn('statut_paiement', ['credit', 'partielle'])
            ->count();

        // Produits en stock faible
        $stockFaible = Produit::all()
            ->filter(fn ($p) => $p->stock_disponible <= 5)
            ->count();
        /* =======================
         * GRAPHIQUE VENTES PAR JOUR
         * ======================= */
        $ventesParJour = Vente::select(
                DB::raw('DATE(date_vente) as date'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy(DB::raw('DATE(date_vente)'))
            ->orderBy('date')
            ->limit(10)
            ->get();

        /* =======================
         * PRODUITS LES PLUS VENDUS
         * ======================= */
        $topProduits = DB::table('vente_produit')
            ->join('produits', 'produits.id', '=', 'vente_produit.produit_id')
            ->select(
                'produits.nom',
                DB::raw('SUM(vente_produit.quantite) as total')
            )
            ->groupBy('produits.nom')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        /* =======================
         * REPARTITION DES PAIEMENTS
         * ======================= */
        $statuts = Vente::select(
                'statut_paiement',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('statut_paiement')
            ->pluck('total', 'statut_paiement');

        /* =======================
         * DERNIERES VENTES
         * ======================= */
        $dernieresVentes = Vente::orderByDesc('date_vente')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'ventesJour',
            'ventesMois',
            'encaisseJour',
            'totalCredits',
            'nbVentesCredit',
            'stockFaible',
            'ventesParJour',
            'topProduits',
            'statuts',
            'dernieresVentes'
        ));
    }
}
