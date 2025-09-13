<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    use HasFactory;
    protected $fillable = [
        'numeroFacture',
        'numCommande',
        'commande_id',
        'user_id',
        'username',
        'montant_total',
        'fichier_pdf'
    ];

    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function generateNumFacture()
    {
        $date = now();
        $day = $date->format('d');
        $month = $date->format('m');

        // Compter le nombre de factures aujourd'hui
        $orderNumber = Facture::whereDate('created_at', $date->format('Y-m-d'))->count() + 1;

        return "GB-FACT{$day}{$month}{$orderNumber}";
    }
}
