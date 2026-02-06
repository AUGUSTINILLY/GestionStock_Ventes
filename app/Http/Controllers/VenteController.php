<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;


class VenteController extends Controller
{
    //
    public function create()
    {
        $produits = Produit::all();
        return view('ventes.create', compact('produits'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'numClient' => 'nullable|string',
            'numeroClient' => 'nullable|string',
            'date_vente' => 'required|date',
            'montant_paye' => 'nullable|numeric|min:0',
            'produits' => 'required|array',
            'produits.*.produit_id' => 'required|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
        ]);

        $vente = null;

        DB::transaction(function () use ($request, &$vente) {

            $total = 0;

            /* ================= 1️⃣ CRÉATION DE LA VENTE ================= */
            $vente = Vente::create([
                'user_id' => auth()->id(),
                'numClient' => $request->numClient,
                'numeroClient' => $request->numeroClient,
                'date_vente' => $request->date_vente,
                'total' => 0, // provisoire
                'statut_paiement' => 'credit', // par défaut
            ]);

            /* ================= 2️⃣ PRODUITS VENDUS ================= */
            foreach ($request->produits as $ligne) {

                $produit = Produit::findOrFail($ligne['produit_id']);
                $quantite = $ligne['quantite'];

                $vente->produits()->attach($produit->id, [
                    'quantite' => $quantite,
                    'prix_vente' => $produit->prix_vente,
                ]);

                $total += $quantite * $produit->prix_vente;
            }

            /* ================= 3️⃣ MISE À JOUR DU TOTAL ================= */
            $vente->update([
                'total' => $total,
            ]);

            /* ================= 4️⃣ PAIEMENT INITIAL (AVANCE) ================= */
            $montantPaye = $request->montant_paye ?? 0;

            if ($montantPaye > 0) {
                $vente->paiements()->create([
                    'montant' => $montantPaye,
                    'date_paiement' => now(),
                    'mode' => 'cash',
                ]);
            }

            /* ================= 5️⃣ STATUT DE PAIEMENT ================= */
            if ($vente->reste_a_payer <= 0) {
                $vente->update(['statut_paiement' => 'payee']);
            } elseif ($vente->montant_paye > 0) {
                $vente->update(['statut_paiement' => 'partielle']);
            } else {
                $vente->update(['statut_paiement' => 'credit']);
            }
        });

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
            ->route('creanciers.index')
            ->with('success', 'Paiement enregistré avec succès');
        }



}
