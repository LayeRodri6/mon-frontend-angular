<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produit extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'produit';
    protected $fillable = [
        'nom',
        'description',
        'prix',
        'stock',
        'image',
        'allergenes',
        'unite',
        'categorie_id',
        'en_promo',
        'pourcentage_promo',
        'date_debut_promo',
        'date_fin_promo'
    ];

    protected $casts = [
        'prix' => 'float',
        'stock' => 'integer',
        'en_promo' => 'boolean',
        'pourcentage_promo' => 'float',
        'date_debut_promo' => 'datetime',
        'date_fin_promo' => 'datetime'
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function getPhotoUrlAttribute()
    {
        return $this->photo ? asset('storage/produits/' . $this->photo) : null;
    }
}
