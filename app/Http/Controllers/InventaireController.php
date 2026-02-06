<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\Produit;
use App\Models\Vente;
use App\Models\Ravitaillement;

class InventaireController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date ?? date('Y-m-d');

        $produits = Produit::all();
        $inventaire = [];

        $totalVente = 0;
        $totalBenefice = 0;
        $totalMontantInitial = 0;
        $totalDepenses = 0;
        $totalMontantFinal = 0;

        foreach ($produits as $produit) {

            /* ================= STOCK INITIAL ================= */
            $entreesAvant = DB::table('ravitaillement_produit')
                ->join('ravitaillements', 'ravitaillements.id', '=', 'ravitaillement_produit.ravitaillement_id')
                ->where('ravitaillement_produit.produit_id', $produit->id)
                ->whereDate('ravitaillements.date_ravitaillement', '<', $date)
                ->sum('ravitaillement_produit.quantite');

            $sortiesAvant = DB::table('vente_produit')
                ->join('ventes', 'ventes.id', '=', 'vente_produit.vente_id')
                ->where('vente_produit.produit_id', $produit->id)
                ->whereDate('ventes.date_vente', '<', $date)
                ->sum('vente_produit.quantite');

            $stockInitial = $entreesAvant - $sortiesAvant;

            /* ================= MOUVEMENTS DU JOUR ================= */
            $entreeJour = DB::table('ravitaillement_produit')
                ->join('ravitaillements', 'ravitaillements.id', '=', 'ravitaillement_produit.ravitaillement_id')
                ->where('ravitaillement_produit.produit_id', $produit->id)
                ->whereDate('ravitaillements.date_ravitaillement', $date)
                ->sum('ravitaillement_produit.quantite');

            $sortieJour = DB::table('vente_produit')
                ->join('ventes', 'ventes.id', '=', 'vente_produit.vente_id')
                ->where('vente_produit.produit_id', $produit->id)
                ->whereDate('ventes.date_vente', $date)
                ->sum('vente_produit.quantite');

            /* ================= CALCULS ================= */
            $stockFinal = $stockInitial + $entreeJour - $sortieJour;

            $montantInitial = $stockInitial * $produit->prix_achat;
            $montantFinal = $stockFinal * $produit->prix_achat;

            $coutAchat = $sortieJour * $produit->prix_achat;
            $coutVente = $sortieJour * $produit->prix_vente;
            $benefice = $coutVente - $coutAchat;

            $depenses = $entreeJour * $produit->prix_achat;

            /* ================= TOTAUX ================= */
            $totalVente += $coutVente;
            $totalBenefice += $benefice;
            $totalMontantInitial += $montantInitial;
            $totalDepenses += $depenses;
            $totalMontantFinal += $montantFinal;

            $inventaire[] = [
                'produit' => $produit->nom,
                'stock_initial' => $stockInitial,
                'entree' => $entreeJour,
                'sortie' => $sortieJour,
                'stock_final' => $stockFinal,
                'montant_initial' => $montantInitial,
                'montant_final' => $montantFinal,
                'cout_vente' => $coutVente,
                'benefice' => $benefice,
            ];
        }

        return view('inventaires.index', compact(
            'inventaire',
            'date',
            'totalVente',
            'totalBenefice',
            'totalMontantInitial',
            'totalDepenses',
            'totalMontantFinal'
        ));
    }



    public function formPeriode(){
        return view('inventaires.formPeriode');
    }
    public function inventaireParPeriode(Request $request)
    {
        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $dateDebut = $request->date_debut;
        $dateFin   = $request->date_fin;

        $produits = Produit::all();
        $inventaire = [];

        // Totaux globaux
        $totalVente = 0;
        $totalBenefice = 0;
        $totalMontantInitial = 0;
        $totalDepenses = 0;
        $totalMontantFinal = 0;

        foreach ($produits as $produit) {

            /* ================= STOCK INITIAL ================= */
            $entreesAvant = DB::table('ravitaillement_produit')
                ->join('ravitaillements', 'ravitaillements.id', '=', 'ravitaillement_produit.ravitaillement_id')
                ->where('ravitaillement_produit.produit_id', $produit->id)
                ->whereDate('ravitaillements.date_ravitaillement', '<', $dateDebut)
                ->sum('ravitaillement_produit.quantite');

            $sortiesAvant = DB::table('vente_produit')
                ->join('ventes', 'ventes.id', '=', 'vente_produit.vente_id')
                ->where('vente_produit.produit_id', $produit->id)
                ->whereDate('ventes.date_vente', '<', $dateDebut)
                ->sum('vente_produit.quantite');

            $stockInitial = $entreesAvant - $sortiesAvant;

            /* ================= MOUVEMENTS PÉRIODE ================= */
            $entreesPeriode = DB::table('ravitaillement_produit')
                ->join('ravitaillements', 'ravitaillements.id', '=', 'ravitaillement_produit.ravitaillement_id')
                ->where('ravitaillement_produit.produit_id', $produit->id)
                ->whereBetween('ravitaillements.date_ravitaillement', [$dateDebut, $dateFin])
                ->sum('ravitaillement_produit.quantite');

            $sortiesPeriode = DB::table('vente_produit')
                ->join('ventes', 'ventes.id', '=', 'vente_produit.vente_id')
                ->where('vente_produit.produit_id', $produit->id)
                ->whereBetween('ventes.date_vente', [$dateDebut, $dateFin])
                ->sum('vente_produit.quantite');

            /* ================= STOCK FINAL ================= */
            $stockFinal = $stockInitial + $entreesPeriode - $sortiesPeriode;

            /* ================= MONTANTS ================= */
            $montantInitial = $stockInitial * $produit->prix_achat;
            $montantFinal   = $stockFinal * $produit->prix_achat;

            $coutVente   = $sortiesPeriode * $produit->prix_vente;
            $coutAchat   = $sortiesPeriode * $produit->prix_achat;
            $benefice    = $coutVente - $coutAchat;

            $depenses = $entreesPeriode * $produit->prix_achat;

            /* ================= TOTAUX ================= */
            $totalVente += $coutVente;
            $totalBenefice += $benefice;
            $totalMontantInitial += $montantInitial;
            $totalDepenses += $depenses;
            $totalMontantFinal += $montantFinal;

            $inventaire[] = [
                'produit' => $produit->nom,
                'stock_initial' => $stockInitial,
                'entree' => $entreesPeriode,
                'sortie' => $sortiesPeriode,
                'stock_final' => $stockFinal,
                'montant_initial' => $montantInitial,
                'montant_final' => $montantFinal,
                'benefice' => $benefice,
            ];
        }

        return view('inventaires.periode', compact(
            'inventaire',
            'dateDebut',
            'dateFin',
            'totalVente',
            'totalBenefice',
            'totalMontantInitial',
            'totalDepenses',
            'totalMontantFinal'
        ));
    }


    public function fonction(Request $request){
        return view('inventaires.fonction');
    }


    public function formPeriodeDate(){
        return view('inventaires.formPeriodeDate');
    }

    public function inventairePeriodeDate(Request $request)
    {
        $dateDebut = $request->date_debut ?? Carbon::now()->toDateString();
        $dateFin   = $request->date_fin ?? Carbon::now()->toDateString();

        $produits = Produit::all();

        // période de dates
        $periode = CarbonPeriod::create($dateDebut, $dateFin);

        $inventaire = [];

        foreach ($periode as $date) {

            $dateJour = $date->toDateString();
            $inventaire[$dateJour] = [];

            foreach ($produits as $produit) {

                /* ========= STOCK INITIAL ========= */
                $entreesAvant = DB::table('ravitaillement_produit')
                    ->join('ravitaillements', 'ravitaillements.id', '=', 'ravitaillement_produit.ravitaillement_id')
                    ->where('ravitaillement_produit.produit_id', $produit->id)
                    ->whereDate('ravitaillements.date_ravitaillement', '<', $dateJour)
                    ->sum('ravitaillement_produit.quantite');

                $sortiesAvant = DB::table('vente_produit')
                    ->join('ventes', 'ventes.id', '=', 'vente_produit.vente_id')
                    ->where('vente_produit.produit_id', $produit->id)
                    ->whereDate('ventes.date_vente', '<', $dateJour)
                    ->sum('vente_produit.quantite');

                $stockInitial = $entreesAvant - $sortiesAvant;

                /* ========= MOUVEMENTS DU JOUR ========= */
                $entreeJour = DB::table('ravitaillement_produit')
                    ->join('ravitaillements', 'ravitaillements.id', '=', 'ravitaillement_produit.ravitaillement_id')
                    ->where('ravitaillement_produit.produit_id', $produit->id)
                    ->whereDate('ravitaillements.date_ravitaillement', $dateJour)
                    ->sum('ravitaillement_produit.quantite');

                $sortieJour = DB::table('vente_produit')
                    ->join('ventes', 'ventes.id', '=', 'vente_produit.vente_id')
                    ->where('vente_produit.produit_id', $produit->id)
                    ->whereDate('ventes.date_vente', $dateJour)
                    ->sum('vente_produit.quantite');

                // STOCK FINAL
                $stockFinal = $stockInitial + $entreeJour - $sortieJour;

                $inventaire[$dateJour][] = [
                    'produit'        => $produit->nom,
                    'stock_initial'  => $stockInitial,
                    'entree'         => $entreeJour,
                    'sortie'         => $sortieJour,
                    'stock_final'    => $stockFinal,
                ];
            }
        }

        return view('inventaires.periodeDate', compact(
            'inventaire',
            'dateDebut',
            'dateFin'
        ));
    }


}
