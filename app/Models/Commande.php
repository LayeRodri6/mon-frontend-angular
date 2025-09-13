<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;
    protected $fillable = [
        'numCommande',
        'nombreDeProduit',
        'username',
        'user_id',
        'montant_total',
        'statut',
        'produits'
    ];


    protected $casts = [
        'produits' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function facture()
    {
        return $this->hasOne(Facture::class);
    }
    public function generateNumCommande()
    {
        $date = now();
        $randomLetters = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 2);
        return "GB-CMD" . $date->format('dm') . $randomLetters;
    }
}
