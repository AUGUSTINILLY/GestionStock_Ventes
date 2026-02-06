<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;
    protected $fillable = [
        'vente_id',
        'montant',
        'date_paiement',
        'mode',
    ];

    public function vente()
    {
        return $this->belongsTo(Vente::class);
    }
}
