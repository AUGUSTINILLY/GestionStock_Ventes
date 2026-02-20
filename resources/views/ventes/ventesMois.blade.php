<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ventes du mois') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2>Ventes du mois</h2>

                    {{-- =======================
                        FILTRES
                    ======================= --}}
                    <form method="GET" class="mb-4">

                        <div class="row">

                            {{-- Choix du mois --}}
                            <div class="col-md-3">
                                <input type="month" name="mois"
                                    value="{{ $mois }}"
                                    class="form-control">
                            </div>

                            {{-- Filtre produit --}}
                            <div class="col-md-4">
                                <select name="produit_id" class="form-control">
                                    <option value="">-- Tous les produits --</option>
                                    @foreach ($produits as $produit)
                                        <option value="{{ $produit->id }}"
                                            {{ $produitId == $produit->id ? 'selected' : '' }}>
                                            {{ $produit->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <button class="btn btn-primary">Filtrer</button>
                            </div>

                        </div>
                    </form>

                    {{-- =======================
                        STATISTIQUES
                    ======================= --}}
                    <div class="row mb-4">

                        <div class="col-md-3">
                            <div class="card bg-primary text-white p-3">
                                <h5>Total ventes</h5>
                                <h3>{{ number_format($totalVentes, 0, ',', ' ') }} FCFA</h3>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card bg-success text-white p-3">
                                <h5>Bénéfice</h5>
                                <h3>{{ number_format($benefice, 0, ',', ' ') }} FCFA</h3>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card bg-warning text-white p-3">
                                <h5>Produits vendus</h5>
                                <h3>{{ $totalProduits }}</h3>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card bg-dark text-white p-3">
                                <h5>Nombre de ventes</h5>
                                <h3>{{ $ventesMois->count() }}</h3>
                            </div>
                        </div>

                    </div>

                    {{-- =======================
                        TABLEAU
                    ======================= --}}
                    <table class="table table-bordered">

                        <thead>
                            <tr>
                                <th>N° Vente</th>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Total</th>
                                <th>Produits</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($ventesMois as $vente)
                                <tr>
                                    <td>{{ $vente->id }}</td>
                                    <td>{{ $vente->date_vente->format('d/m/Y') }}</td>
                                    <td>{{ $vente->numeroClient }}</td>
                                    <td>{{ number_format($vente->total, 0, ',', ' ') }} FCFA</td>
                                    <td>
                                        <ul>
                                            @foreach ($vente->produits as $produit)
                                                <li>
                                                    {{ $produit->nom }}
                                                    ({{ $produit->pivot->quantite }})
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Aucune vente ce mois
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>


                </div>
            </div>
        </div>
    </div>

    
</x-app-layout>

