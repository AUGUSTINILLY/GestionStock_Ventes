<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800">
        Tableau de bord
    </h2>
</x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
<div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card text-bg-white">
                                <a href="{{ route('ventesJour') }}">
                                <div class="card-body">
                                    <h6>Ventes aujourd’hui</h6>
                                    <h3 class="text-green-600 font-bold">
                                        {{ number_format($ventesJour) }} FCFA
                                    </h3>
                                </div>
                                </a>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card text-bg-white">
                                <a href="{{ route('ventesMois') }}">
                                <div class="card-body">
                                    <h6>Ventes du mois</h6>
                                    <h3 class="font-bold">
                                        {{ number_format($ventesMois) }} FCFA
                                    </h3>
                                </div>
                            </a>
                            </div>
                        </div>

                        <div class="col-md-3">
                            
                            <div class="card text-bg-white">
                                <a href="{{ route('creanciers.index') }}">
                                <div class="card-body">
                                    <h6>Crédits en cours</h6>
                                    <h3 class="text-red-600 font-bold">
                                        {{ number_format($totalCredits) }} FCFA
                                    </h3>
                                </div>
                                </a>
                            </div>
                            
                        </div>

                        <div class="col-md-3">
                            <div class="card text-bg-white">
                                <a href="{{ route('stockFaible') }}">
                                <div class="card-body">
                                    <h6>Stock faible</h6>
                                    <h2 class="text-red-600 font-bold">
                                        {{ $stockFaible }} produits
                                    </h2>
                                </div>
                                </a>
                            </div>
                        </div>
                    </div>
        


        {{-- GRAPHIQUES --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

            <div class="bg-white p-4 shadow rounded">
                <h5>Évolution des ventes</h5>
                <canvas id="chartVentes"></canvas>
            </div>

            <div class="bg-white p-4 shadow rounded">
                <h5>Produits les plus vendus</h5>
                <canvas id="chartProduits"></canvas>
            </div>

        </div>

        {{-- TABLEAU DERNIERES VENTES --}}
        <div class="bg-white p-4 shadow rounded">
            <h5>Dernières ventes</h5>

            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Client</th>
                        <th>Total</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dernieresVentes as $v)
                    <tr>
                        <td>{{ $v->date_vente->format('d/m/Y') }}</td>
                        <td>{{ $v->numClient }}</td>
                        <td>{{ number_format($v->total) }}</td>
                        <td>
                            <span class="badge 
                            {{ $v->statut_paiement == 'payee' ? 'bg-success' : 'bg-warning' }}">
                            {{ $v->statut_paiement }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
/* VENTES */
new Chart(document.getElementById('chartVentes'), {
    type: 'line',
    data: {
        labels: {!! json_encode($ventesParJour->pluck('date')) !!},
        datasets: [{
            label: 'Ventes',
            data: {!! json_encode($ventesParJour->pluck('total')) !!},
            borderWidth: 2
        }]
    }
});

/* PRODUITS */
new Chart(document.getElementById('chartProduits'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($topProduits->pluck('nom')) !!},
        datasets: [{
            label: 'Quantité vendue',
            data: {!! json_encode($topProduits->pluck('total')) !!}
        }]
    }
});
</script>

</x-app-layout>
