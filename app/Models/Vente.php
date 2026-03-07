<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'numClient',
        'numeroClient',
        'total',
        'date_vente',
        'statut_paiement',
    ];

    protected $casts = [
        'date_vente' => 'date',
    ];

    /* ================= RELATIONS ================= */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'vente_produit')
            ->withPivot('quantite', 'prix_vente')
            ->withTimestamps();
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    /* ================= ATTRIBUTS CALCULÉS ================= */

    // Total déjà payé
    public function getMontantPayeAttribute()
    {
        return $this->paiements()->sum('montant');
    }

    // Reste à payer
    public function getResteAPayerAttribute()
    {
        return max(0, $this->total - $this->montant_paye);
    }

    // Est-ce un créancier ?
    public function getEstCreancierAttribute()
    {
        return $this->reste_a_payer > 0;
    }

    
}
