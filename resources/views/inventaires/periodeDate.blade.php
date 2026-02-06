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
                    @foreach($inventaire as $date => $lignes)

                        <h4 class="mt-4">📅 {{ date('d/m/Y', strtotime($date)) }}</h4>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Stock initial</th>
                                    <th>Entrée</th>
                                    <th>Sortie</th>
                                    <th>Stock final</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lignes as $ligne)
                                <tr>
                                    <td>{{ $ligne['produit'] }}</td>
                                    <td>{{ $ligne['stock_initial'] }}</td>
                                    <td>{{ $ligne['entree'] }}</td>
                                    <td>{{ $ligne['sortie'] }}</td>
                                    <td>{{ $ligne['stock_final'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                    @endforeach
                </div>
            </div>
        </div>
    </div>

    
</x-app-layout>