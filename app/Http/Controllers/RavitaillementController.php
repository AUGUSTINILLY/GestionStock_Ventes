<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Ravitaillement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RavitaillementController extends Controller
{
    //
    public function create()
    {
        $produits = Produit::all();
        return view('ravitaillements.create', compact('produits'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'fournisseur' => 'required|string',
            'numeroFournisseur' => 'nullable|string',
            'date_ravitaillement' => 'required|date',
            'produits' => 'required|array',
            'produits.*.produit_id' => 'required|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {

            $total = 0;

            // 1️⃣ Création du ravitaillement
            $ravitaillement = Ravitaillement::create([
                'fournisseur' => $request->fournisseur,
                'numeroFournisseur' => $request->numeroFournisseur,
                'date_ravitaillement' => $request->date_ravitaillement,
                'total' => 0, // provisoire
            ]);

            // 2️⃣ Ajout des produits ravitaillés
            foreach ($request->produits as $ligne) {

                $produit = Produit::findOrFail($ligne['produit_id']);
                $quantite = $ligne['quantite'];
                $prixAchat = $produit->prix_achat;

                $ravitaillement->produits()->attach($produit->id, [
                    'quantite' => $quantite,
                    'prix_achat' => $prixAchat,
                ]);

                $total += $quantite * $prixAchat;
            }

            // 3️⃣ Mise à jour du total
            $ravitaillement->update([
                'total' => $total,
            ]);
        });

        return redirect()->back()->with('success', 'Ravitaillement enregistré avec succès');
    }

    public function ravitaillerProduit($id){
        $produit = Produit::findOrFail($id);
        return view('ravitaillements.ravitaillementProduit', compact('produit'));
    }

    public function ravitaillementProduit(Request $request, $id)
    {
        $request->validate([
            'fournisseur' => 'required|string',
            'numeroFournisseur' => 'nullable|string',
            'date_ravitaillement' => 'required|date',
            'quantite' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $id) {

            $produit = Produit::findOrFail($id);

            $quantite = $request->quantite;
            $prixAchat = $produit->prix_achat;

            // 1️⃣ Création du ravitaillement
            $ravitaillement = Ravitaillement::create([
                'fournisseur' => $request->fournisseur,
                'numeroFournisseur' => $request->numeroFournisseur,
                'date_ravitaillement' => $request->date_ravitaillement,
                'total' => $quantite * $prixAchat,
            ]);

            // 2️⃣ Attacher le produit
            $ravitaillement->produits()->attach($produit->id, [
                'quantite' => $quantite,
                'prix_achat' => $prixAchat,
            ]);
        });

        return redirect()->back()
            ->with('success', 'Ravitaillement du produit effectué avec succès');
    }


    public function index(Request $request)
    {
        $date = $request->date;

        $ravitaillements = Ravitaillement::with('produits')
            ->when($date, function ($query) use ($date) {
                $query->whereDate('date_ravitaillement', $date);
            })
            ->orderBy('date_ravitaillement', 'desc')
            ->get();

        return view('ravitaillements.index', compact('ravitaillements', 'date'));
    }

}
