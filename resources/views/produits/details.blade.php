<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Détails du produit') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="col-md-3 mb-4">
                        <div class="card">
                            
                            <div class="card-body">
                                <h5 class="card-title d-flex justify-content-between">
                                    <span>{{ $produit->nom }}</span>
                                    <span><strong style="color: red">{{ $produit->quantite }}</strong></span>
                                </h5>
                                <p class="text-muted">{{ $produit->categorie->nom }}</p>
                                <p><strong>{{ $produit->prix_achat }} FCFA</strong></p>
                                <p><strong>{{ $produit->prix_vente }} FCFA</strong></p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
</x-app-layout>
