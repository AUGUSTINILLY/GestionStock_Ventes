<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Paiement du crédit
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded p-6">
                <div class="row">
                    <h2>Détail Achat</h2>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Produits</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <tr>
                                <td>{{ date('d/m/Y ', strtotime($vente->date_vente)) }}</td>
                                <td>{{ $vente->numClient }}</td>
                                <td>
                                    @foreach($vente->produits as $produit)
                                        <div>
                                            . {{ $produit->nom }}
                                            <strong>(x{{ $produit->pivot->quantite }})</strong>
                                        </div>
                                    @endforeach
                                </td>
                                <td>{{ $vente->total }} FCFA</td>
                                <td>
                                    <a href="{{ route('ventes.recu', $vente->id) }}" class="btn btn-sm btn-success">
                                        🧾 Reçu
                                    </a>
                                </td>
                            </tr>
                            
                        </tbody>
                    </table>
                </div>
                <p><strong>Client :</strong> {{ $vente->numClient }}</p>
                <p><strong>Total :</strong> {{ $vente->total }} FCFA</p>
                <p><strong>Déjà payé :</strong> {{ $vente->montant_paye }} FCFA</p>
                <p class="text-danger">
                    <strong>Reste à payer :</strong>
                    {{ $vente->reste_a_payer }} FCFA
                </p>

                <form method="POST" action="">
                    @csrf

                    <div class="mb-3">
                        <label>Montant à payer</label>
                        <input type="number"
                               name="montant"
                               class="form-control"
                               max="{{ $vente->reste_a_payer }}"
                               required>
                    </div>

                    <button class="btn btn-success">
                        Enregistrer paiement
                    </button>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
