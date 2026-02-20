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
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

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
                        
                            <tr>
                                <td>{{ $produit->id }}</td>
                                <td>{{ $produit->categorie->nom }}</td>
                                <td>{{ $produit->nom }}</td>
                                <td>{{ $produit->prix_achat }}</td>
                                <td>{{ $produit->prix_vente }}</td>

                                {{-- STOCK ACTUEL --}}
                                <td>
                                    @if($produit->stock_disponible <= 0)
                                        <span class="badge bg-danger">
                                            {{ $produit->stock_disponible }}
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            {{ $produit->stock_disponible }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('liste_produits') }}"
                                    class="btn btn-secondary btn-sm">Retour</a>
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
                        </tbody>
                    </table>
                    @role('admin|employeur')
                    <div class="card">
                        
                        <div class="card-body">
                            <h5 class="card-title d-flex justify-content-between">
                                Modifier le produit
                            </h5>
                            <form action="{{ route('update_produit', $produit->id) }}" method="POST" class="card p-4 shadow mt-3" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col">
                                        <label for="categorie_id" class="form-label">Catégorie</label>
                                        <select name="categorie_id" id="categorie_id" class="form-select" required>
                                            <option value="{{ $produit->categorie->nom }}">{{ $produit->categorie->nom }}</option>
                                            @foreach($categories as $categorie)
                                                <option value="{{ $categorie->id }}">{{ $categorie->nom }}</option>
                                            @endforeach
                                        </select>
                                        <label for="nom" class="form-label">Nom:</label>
                                        <input type="text" class="form-control" id="nom" name="nom" value="{{$produit->nom}}">

                                        
                                    </div>
                                    <div class="col">
                                        <label for="prix_achat" class="form-label">Prix d'achat:</label>
                                        <input type="number" class="form-control" id="prix_achat" name="prix_achat" value="{{$produit->prix_achat}}">

                                        <label for="prix_vente" class="form-label">Prix de vente:</label>
                                        <input type="number" class="form-control" id="prix_vente" name="prix_vente" value="{{$produit->prix_vente}}">

                                        
                                    </div>
                                </div>
                            
                                <div class="mt-3">
                                            <button type="submit" class="btn btn-primary">Modifier</button>
                                            <a href="#" class="btn btn-danger">Supprimer</a>
                                            <a href="{{ route('liste_produits') }}" class="btn btn-secondary">Retour</a>
                                            
                                        </div>
                            </form>

                        </div>
                    </div>
                    @endrole
                </div>
            </div>
        </div>
    </div>

    
</x-app-layout>
