<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantite_vendue',
        'prix_unitaire',
        'montant_total',
        'date_vente',
    ];

    protected $casts = [
        'date_vente' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
