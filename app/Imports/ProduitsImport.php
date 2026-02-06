<?php
namespace App\Imports;

use App\Models\Produit;
use App\Models\Categorie;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProduitsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Création ou récupération de la catégorie
        $categorie = Categorie::firstOrCreate([
            'nom' => $row['categorie']
        ]);

        return new Produit([
            'categorie_id' => $categorie->id,
            'nom'          => $row['nom'],
            'prix_achat'   => $row['prix_achat'],
            'prix_vente'   => $row['prix_vente'],
        ]);
    }
}
