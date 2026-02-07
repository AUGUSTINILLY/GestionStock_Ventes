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

                $produit->decrement('stock_actuel', $quantite);

                $total += $quantite * $produit->prix_vente;
            }

            $vente->update(['total' => $total]);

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
            ->route('creanciers.index')
            ->with('success', 'Paiement enregistré avec succès');
        }



}
