<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Liste des Produits') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            @role('admin|employeur')
                                <a href="{{ route('create_produit') }}" class="btn btn-primary btn-sm">
                                    Ajouter
                                </a>
                                <a href="{{ route('produits.import.form') }}" class="btn btn-success btn-sm">
                                    Importer des Produits
                                </a>
                            @endrole
                            
                        
                        </div>
                        <div>
                            <h3>Total : {{$nbrProduit}}</h3>
                        </div>
                        {{-- FILTRE PAR PRODUIT --}}
                        <form method="GET" class="d-flex">
                            <input type="text"
                                name="produit"
                                value="{{ $produitFiltre }}"
                                placeholder="Filtrer par produit"
                                class="form-control form-control-sm me-2">
                            <button class="btn btn-sm btn-secondary">Filtrer</button>
                        </form>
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
                        @foreach ($produits as $produit)
                            <tr>
                                <td>{{ $produit->id }}</td>
                                <td>{{ $produit->categorie->nom }}</td>
                                <td>{{ $produit->nom }}</td>
                                <td>{{ $produit->prix_achat }}</td>
                                <td>{{ $produit->prix_vente }}</td>

                                {{-- STOCK ACTUEL --}}
                                <td>
                                    @if($produit->stock_actuel <= 0)
                                        <span class="badge bg-danger">
                                            {{ $produit->stock_actuel }}
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            {{ $produit->stock_actuel }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('details_produit', $produit->id) }}"
                                    class="btn btn-info btn-sm">Détails</a>
                                    @role('admin|employeur')
                                        <a href="{{ route('update_produit', $produit->id) }}"
                                        class="btn btn-primary btn-sm">Modifier</a>

                                        <form action="{{ route('supprimer_produit', $produit->id) }}"
                                            method="POST"
                                            style="display:inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Supprimer ce produit ?')">
                                                Supprimer
                                            </button>
                                        </form>
                                    @endrole
                                    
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