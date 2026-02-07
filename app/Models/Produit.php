<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class Produit extends Model
{
    use HasFactory;
    protected $fillable = [
        'categorie_id',
        'nom',
        'prix_achat',
        'prix_vente',
    ];

    // Un produit appartient à une catégorie
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    // Un produit peut être vendu dans plusieurs ventes
    public function ventes()
    {
        return $this->belongsToMany(Vente::class, 'vente_produit')
            ->withPivot('quantite', 'prix_vente')
            ->withTimestamps();
    }

    // Un produit peut être ravitaillé plusieurs fois
    public function ravitaillements()
    {
        return $this->belongsToMany(Ravitaillement::class, 'ravitaillement_produit')
            ->withPivot('quantite', 'prix_achat')
            ->withTimestamps();
    }
    public function getStockDisponibleAttribute()
    {
        $entrees = DB::table('ravitaillement_produit')
            ->where('produit_id', $this->id)
            ->sum('quantite');

        $sorties = DB::table('vente_produit')
            ->where('produit_id', $this->id)
            ->sum('quantite');

        return $entrees - $sorties;
    }
}
