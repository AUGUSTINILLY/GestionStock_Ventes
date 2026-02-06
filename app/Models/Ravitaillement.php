<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ravitaillement extends Model
{
    use HasFactory;
    protected $fillable = [
        'fournisseur',
        'numeroFournisseur',
        'total',
        'date_ravitaillement',
    ];

    protected $casts = [
        'date_ravitaillement' => 'date',
    ];

    // Un ravitaillement contient plusieurs produits
    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'ravitaillement_produit')
            ->withPivot('quantite', 'prix_achat')
            ->withTimestamps();
    }
    
}
