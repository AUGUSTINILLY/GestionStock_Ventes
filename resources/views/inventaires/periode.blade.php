<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Inventaire du {{ date('d/m/Y', strtotime($dateDebut)) }}
            au {{ date('d/m/Y', strtotime($dateFin)) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3>Inventaire du {{ date('d/m/Y', strtotime($dateDebut)) }}
                        au {{ date('d/m/Y', strtotime($dateFin)) }}</h3>

                    {{-- FILTRE --}}
                    <form method="GET" class="row mb-3">
                        <div class="col-md-3">
                            <input type="date" name="date_debut" value="{{ $dateDebut }}" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <input type="date" name="date_fin" value="{{ $dateFin }}" class="form-control" required>
                        </div>
                        <div class="col">
                            <button class="btn btn-primary">Filtrer</button>
                        </div>
                    </form>

                    {{-- TOTAUX --}}
                    <div class="row mb-3">
                        <div class="col">💰 Vente : <strong>{{ $totalVente }}</strong></div>
                        <div class="col">📈 Bénéfice : <strong>{{ $totalBenefice }}</strong></div>
                        <div class="col">📦 Montant initial : <strong>{{ $totalMontantInitial }}</strong></div>
                        <div class="col">💸 Dépenses : <strong>{{ $totalDepenses }}</strong></div>
                        <div class="col">🏁 Montant final : <strong>{{ $totalMontantFinal }}</strong></div>
                    </div>

                    {{-- TABLEAU --}}
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Stock initial</th>
                                <th>Entrée</th>
                                <th>Sortie</th>
                                <th>Stock final</th>
                                <th>Montant final</th>
                                <th>Bénéfice</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inventaire as $ligne)
                                <tr>
                                    <td>{{ $ligne['produit'] }}</td>
                                    <td>{{ $ligne['stock_initial'] }}</td>
                                    <td>{{ $ligne['entree'] }}</td>
                                    <td>{{ $ligne['sortie'] }}</td>
                                    <td>{{ $ligne['stock_final'] }}</td>
                                    <td>{{ $ligne['montant_final'] }}</td>
                                    <td>{{ $ligne['benefice'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    
</x-app-layout>
