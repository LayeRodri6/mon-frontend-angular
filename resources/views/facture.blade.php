<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Facture {{ $numFacture }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .info { margin-bottom: 20px; display: flex; justify-content: space-between; }
        .info-left, .info-right { width: 45%; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .total { font-weight: bold; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; border-top: 1px solid #333; padding-top: 10px; }
        .invoice-numbers { margin: 15px 0; background-color: #f9f9f9; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
<div class="header">
    <h1>FACTURE</h1>
    <div class="invoice-numbers">
        <p><strong>Numéro de Facture:</strong> {{ $numFacture }}</p>
        <p><strong>Numéro de Commande:</strong> {{ $commande->numCommande }}</p>
        <p><strong>Date de Facture:</strong> {{ $commande->created_at->format('d/m/Y H:i') }}</p>
    </div>
</div>

<div class="info">
    <div class="info-left">
        <h3>Informations de l'entreprise</h3>
        <p><strong>GB Company</strong></p>
        <p>123 Rue de la Boulangerie</p>
        <p>16000 Dakar, Sénégal</p>
        <p>Tél: +33 1 23 45 67 89</p>
        <p>Email: contact@gbcompany.com</p>
    </div>

    <div class="info-right">
        <h3>Informations du client</h3>
        <p><strong>Client:</strong> {{ $commande->username }}</p>
        <p><strong>Email Client:</strong> {{ $commande->email }}</p>
    </div>
</div>

<table>
    <thead>
    <tr>
        <th>Produit</th>
        <th>Quantité</th>
        <th>Prix unitaire</th>
        <th>Total</th>
    </tr>
    </thead>
    <tbody>
    @php
        $produits = json_decode($commande->produits, true);
        $sousTotal = 0;
    @endphp
    @foreach($produits as $produit)
        @php
            $totalProduit = $produit['prix'] * $produit['quantity'];
            $sousTotal += $totalProduit;
        @endphp
        <tr>
            <td>{{ $produit['nom'] }}</td>
            <td>{{ $produit['quantity'] }}</td>
            <td>{{ number_format($produit['prix'], 0, ',', ' ') }} FCFA</td>
            <td>{{ number_format($totalProduit, 0, ',', ' ') }} FCFA</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
    <tr>
        <td colspan="3" style="text-align: right;"><strong>Sous-total:</strong></td>
        <td><strong>{{ number_format($sousTotal, 0, ',', ' ') }} FCFA</strong></td>
    </tr>
    <tr>
        <td colspan="3" style="text-align: right;"><strong>Frais de livraison:</strong></td>
        <td><strong>{{ number_format($commande->montant_total - $sousTotal, 0, ',', ' ') }} FCFA</strong></td>
    </tr>
    <tr class="total">
        <td colspan="3" style="text-align: right;"><strong>Total TTC:</strong></td>
        <td><strong>{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</strong></td>
    </tr>
    </tfoot>
</table>

<div class="footer">
    <p>Merci pour votre confiance !</p>
    <p>GB Company - SIRET: 123 456 789 00012 - APE: 4711D</p>
    <p>Facture établie électroniquement - Valeur fiscale</p>
</div>
</body>
</html>
