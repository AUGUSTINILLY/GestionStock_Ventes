<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Liste des Ventes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="GET" class="row mb-3">
                        <div class="col-md-3">
                            <input type="date" name="date" value="{{ $date }}" class="form-control">
                        </div>
                        <div class="col">
                            <button class="btn btn-primary">Filtrer</button>
                        </div>
                    </form>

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
                            @foreach($ventes as $vente)
                            <tr>
                                <td>{{ date('d/m/Y H:i', strtotime($vente->date_vente)) }}</td>
                                <td>{{ $vente->numClient }}</td>
                                <td>
                                    @foreach($vente->produits as $produit)
                                        <div>
                                            • {{ $produit->nom }}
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
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    
</x-app-layout>
@extends('layoutApp')

@section('content')
<div class="container">



</div>
@endsection
