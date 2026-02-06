<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Liste des Ravitaillements') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- FILTRE PAR DATE --}}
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
                                <th>Fournisseur</th>
                                <th>Produits approvisionnés</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($ravitaillements as $rav)
                            <tr>
                                <td>{{ date('d/m/Y', strtotime($rav->date_ravitaillement)) }}</td>

                                <td>
                                    {{ $rav->fournisseur }} <br>
                                    <small>{{ $rav->numeroFournisseur }}</small>
                                </td>

                                <td>
                                    @foreach($rav->produits as $produit)
                                        <div>
                                            • {{ $produit->nom }}
                                            <strong>(x{{ $produit->pivot->quantite }})</strong>
                                        </div>
                                    @endforeach
                                </td>

                                <td>{{ $rav->total }} FCFA</td>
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


@endsection
