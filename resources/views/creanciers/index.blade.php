<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Liste des créanciers
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded p-6">

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Téléphone</th>
                            <th>Total</th>
                            <th>Payé</th>
                            <th>Reste</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($creanciers as $vente)
                            <tr>
                                <td>{{ $vente->numClient }}</td>
                                <td>{{ $vente->numeroClient }}</td>
                                <td>{{ $vente->total }} FCFA</td>
                                <td>{{ $vente->montant_paye }} FCFA</td>
                                <td class="text-danger fw-bold">
                                    {{ $vente->reste_a_payer }} FCFA
                                </td>
                                <td>
                                    <a href="{{ route('creanciers.payer', $vente->id) }}"
                                       class="btn btn-sm btn-success">
                                        Payer
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
