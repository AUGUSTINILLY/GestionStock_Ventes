<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Validation\ValidationException;



class VenteController extends Controller
{
    //
    public function create()
    {
        $produits = Produit::all();
        return view('ventes.create', compact('produits'));
    }
    

    public function ventesJour(Request $request)
    {
        $today = now()->toDateString();

        /* =======================
        * FILTRE PRODUIT
        * ======================= */
        $produitId = $request->produit_id;

        /* =======================
        * REQUETE VENTES DU JOUR
        * ======================= */
        $ventesJour = Vente::with('produits')
            ->whereDate('date_vente', $today)
            ->when($produitId, function ($query) use ($produitId) {
                $query->whereHas('produits', function ($q) use ($produitId) {
                    $q->where('produits.id', $produitId);
                });
            })
            ->orderBy('date_vente', 'desc')
            ->get();

        /* =======================
        * MONTANT TOTAL
        * ======================= */
        $totalVentes = $ventesJour->sum('total');

        /* =======================
        * NOMBRE TOTAL PRODUITS VENDUS
        * ======================= */
        $totalProduits = $ventesJour->flatMap(function ($vente) {
            return $vente->produits;
        })->sum('pivot.quantite');

        /* =======================
        * CALCUL BENEFICE
        * ======================= */
        $benefice = 0;

        foreach ($ventesJour as $vente) {
            foreach ($vente->produits as $produit) {

                $quantite = $produit->pivot->quantite;
                $prixVente = $produit->pivot->prix_vente;
                $prixAchat = $produit->prix_achat;

                $benefice += ($prixVente - $prixAchat) * $quantite;
            }
        }

        /* =======================
        * LISTE PRODUITS POUR FILTRE
        * ======================= */
        $produits = Produit::orderBy('nom')->get();

        return view('ventes.ventesJour', compact(
            'ventesJour',
            'totalVentes',
            'benefice',
            'totalProduits',
            'produits',
            'produitId'
        ));
    }



    public function ventesMois(Request $request)
    {
        /* =======================
        * MOIS SELECTIONNE
        * ======================= */
        $mois = $request->mois ?? now()->format('Y-m');

        $produitId = $request->produit_id;

        /* =======================
        * REQUETE VENTES DU MOIS
        * ======================= */
        $ventesMois = Vente::with('produits')
            ->whereYear('date_vente', substr($mois, 0, 4))
            ->whereMonth('date_vente', substr($mois, 5, 2))
            ->when($produitId, function ($query) use ($produitId) {
                $query->whereHas('produits', function ($q) use ($produitId) {
                    $q->where('produits.id', $produitId);
                });
            })
            ->orderBy('date_vente', 'desc')
            ->get();

        /* =======================
        * TOTAL VENTES
        * ======================= */
        $totalVentes = $ventesMois->sum('total');

        /* =======================
        * TOTAL PRODUITS VENDUS
        * ======================= */
        $totalProduits = $ventesMois->flatMap(function ($vente) {
            return $vente->produits;
        })->sum('pivot.quantite');

        /* =======================
        * BENEFICE
        * ======================= */
        $benefice = 0;

        foreach ($ventesMois as $vente) {
            foreach ($vente->produits as $produit) {

                $quantite = $produit->pivot->quantite;
                $prixVente = $produit->pivot->prix_vente;
                $prixAchat = $produit->prix_achat;

                $benefice += ($prixVente - $prixAchat) * $quantite;
            }
        }

        /* =======================
        * PRODUITS POUR FILTRE
        * ======================= */
        $produits = Produit::orderBy('nom')->get();

        return view('ventes.ventesMois', compact(
            'ventesMois',
            'totalVentes',
            'benefice',
            'totalProduits',
            'produits',
            'produitId',
            'mois'
        ));
    }


    

    public function store(Request $request)
    {
        
        $request->validate([
            'date_vente' => 'required|date',
            'produits' => 'required|array',
            'produits.*.produit_id' => 'required|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
        ]);

        try {

            DB::beginTransaction();

            $vente = Vente::create([
                'user_id' => auth()->id(),
                'numClient' => $request->numClient,
                'numeroClient' => $request->numeroClient,
                'date_vente' => $request->date_vente,
                'total' => 0,
                'statut_paiement' => 'credit',
            ]);

            $total = 0;

            foreach ($request->produits as $ligne) {

                $produit  = Produit::findOrFail($ligne['produit_id']);
                $quantite = $ligne['quantite'];

                if ($quantite > $produit->stock_disponible) {
                    throw ValidationException::withMessages([
                        'stock' => "Stock insuffisant pour {$produit->nom} (disponible : {$produit->stock_disponible})"
                    ]);
                }

                $vente->produits()->attach($produit->id, [
                    'quantite' => $quantite,
                    'prix_vente' => $produit->prix_vente,
                ]);

                //$produit->decrement('stock_disponible', $quantite);

                $total += $quantite * $produit->prix_vente;
            }

            $vente->update(['total' => $total]);

            $montantPaye = $request->montant_paye ?? 0;

            // Enregistrer paiement si > 0
            if (($montantPaye > 0)&&($montantPaye < $total)) {
                $vente->paiements()->create([
                        'montant' => $montantPaye,
                        'date_paiement' => now(),
                        'mode' => 'cash',
                    ]);
                
            }else{
                    throw ValidationException::withMessages([
                        'Montant' => "Le montant payé {$montantPaye} est supérieur au cout des produits achétés {$vente->total}"
                    ]);
                }

            // Déterminer le statut
            if ($montantPaye == 0) {
                $vente->update(['statut_paiement' => 'credit']);
            } elseif ($montantPaye < $vente->total) {
                $vente->update(['statut_paiement' => 'partielle']);
            } else {
                $vente->update(['statut_paiement' => 'payee']);
            }

            DB::commit();

        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->errors())->withInput();
        }

        return redirect()
            ->route('ventes.recu', $vente->id)
            ->with('success', 'Vente enregistrée avec succès');
    }


    public function recu($id)
    {
        $vente = Vente::with('produits')->findOrFail($id);

        $pdf = Pdf::loadView('ventes.recu_pdf', compact('vente'));

        return $pdf->stream('recu_vente_'.$vente->id.'.pdf');
        // ou ->download(...)
    }
    public function index(Request $request)
    {
        $date = $request->date;

        $ventes = Vente::with('produits')
            ->when($date, function ($query) use ($date) {
                $query->whereDate('date_vente', $date);
            })
            ->orderBy('date_vente', 'desc')
            ->get();

        return view('ventes.index', compact('ventes', 'date'));
    }
    public function creanciers()
    {
        $creanciers = Vente::with('paiements')
            ->whereIn('statut_paiement', ['credit', 'partielle'])
            ->get();

        return view('creanciers.index', compact('creanciers'));
    }

    public function formPaiement(Vente $vente)
    {
        return view('creanciers.payer', compact('vente'));
    }

    public function payerCredit(Request $request, Vente $vente)
    {
        $request->validate([
            'montant' => 'required|numeric|min:1'
        ]);

        DB::transaction(function () use ($request, $vente) {

            // 1️⃣ Sécurité : ne pas payer plus que le reste
            if ($request->montant > $vente->reste_a_payer) {
                throw new \Exception("Le montant dépasse le reste à payer");
            }

            // 2️⃣ Enregistrer le paiement
            $vente->paiements()->create([
                'montant' => $request->montant,
                'date_paiement' => now(),
                'mode' => 'cash',
            ]);

            // 3️⃣ Mise à jour du statut (automatique via accessors)
            if ($vente->reste_a_payer - $request->montant <= 0) {
                $vente->update(['statut_paiement' => 'payee']);
            } else {
                $vente->update(['statut_paiement' => 'partielle']);
            }
        });

        return redirect()
            ->route('creanciers.recu', $vente->id)
            ->with('success', 'Paiement enregistré avec succès');
        }

    public function recu_creancier($id)
    {
        $vente = Vente::with('produits')->findOrFail($id);

        $pdf = Pdf::loadView('creanciers.recu_pdf', compact('vente'));

        return $pdf->stream('recu_vente_'.$vente->id.'.pdf');
        // ou ->download(...)
    }



}
