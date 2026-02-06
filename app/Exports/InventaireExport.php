<?php

namespace App\Exports;

use App\Models\Produit;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class InventaireExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        $produits = Produit::with('categorie')->get();

        return $produits->map(function ($produit) {

            $entrees = DB::table('ravitaillement_produit')
                ->where('produit_id', $produit->id)
                ->sum('quantite');

            $sorties = DB::table('vente_produit')
                ->where('produit_id', $produit->id)
                ->sum('quantite');

            $stock = $entrees - $sorties;

            return [
                'ID' => $produit->id,
                'Catégorie' => $produit->categorie->nom,
                'Produit' => $produit->nom,
                'Prix Achat' => $produit->prix_achat,
                'Prix Vente' => $produit->prix_vente,
                'Stock Actuel' => $stock,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Catégorie',
            'Produit',
            'Prix Achat',
            'Prix Vente',
            'Stock Actuel',
        ];
    }
}
