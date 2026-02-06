<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: DejaVu Sans; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; }
    </style>
</head>
<body>

<h3 align="center">REÇU DE VENTE</h3>

<p>
    <strong>Date :</strong> {{ date('d/m/Y H:i', strtotime($vente->date_vente)) }} <br>
    <strong>Client :</strong> {{ $vente->numClient }} <br>
    <strong>Téléphone :</strong> {{ $vente->numeroClient }}
</p>

<table>
    <thead>
        <tr>
            <th>Produit</th>
            <th>Quantité</th>
            <th>Prix Unitaire</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($vente->produits as $p)
        <tr>
            <td>{{ $p->nom }}</td>
            <td>{{ $p->pivot->quantite }}</td>
            <td>{{ $p->pivot->prix_vente }}</td>
            <td>{{ $p->pivot->quantite * $p->pivot->prix_vente }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<div align="right">
<h4>TOTAL : {{ $vente->total }} FCFA</h4>
<h4>PAYE : {{ $vente->montant_paye }} FCFA</h4>
<h4>RESTE : {{ $vente->reste_a_payer }} FCFA</h4>

</div>
<p align="center"><a href="{{ route('ventes.create') }}">Merci pour votre confiance 🙏</a></p>

</body>
</html>
