<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Produits en rupture') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            
                            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">
                                Acceuil
                            </a> 
                        
                        </div>

                        <div>
                            
                            <h5> Total :{{$stockFaible}} </h5> 
                        
                        </div>
                    </div>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Catégorie</th>
                                <th>Nom</th>
                                <th>Prix achat</th>
                                <th>Prix vente</th>
                                <th>Stock actuel</th> {{-- NOUVEAU --}}
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($produitsFaibles as $produit)
                            <tr>
                                <td>{{ $produit->id }}</td>
                                <td>{{ $produit->categorie->nom }}</td>
                                <td>{{ $produit->nom }}</td>
                                <td>{{ $produit->prix_achat }}</td>
                                <td>{{ $produit->prix_vente }}</td>

                                {{-- STOCK ACTUEL --}}
                                <td>
                                    <span class="badge bg-danger">
                                        {{ $produit->stock_actuel }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('ravitaillerProduit', $produit->id) }}"
                                        class="btn btn-primary btn-sm">Ravitailler</a>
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