<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajout de Produit') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                        <form action="{{ route('create_produit') }}" method="POST" class="card p-4 shadow mt-3" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col">
                                    <label for="categorie_id" class="form-label">Catégorie</label>
                                    <select name="categorie_id" id="categorie_id" class="form-select" required>
                                        <option value="">-- Choisir une catégorie --</option>
                                        @foreach($categories as $categorie)
                                            <option value="{{ $categorie->id }}">{{ $categorie->nom }}</option>
                                        @endforeach
                                    </select>
                                    <label for="nom" class="form-label">Nom:</label>
                                    <input type="text" class="form-control" id="nom" name="nom">

                                    
                                </div>
                                <div class="col">
                                    <label for="prix_achat" class="form-label">Prix d'achat:</label>
                                    <input type="number" class="form-control" id="prix_achat" name="prix_achat">

                                    <label for="prix_vente" class="form-label">Prix de vente:</label>
                                    <input type="number" class="form-control" id="prix_vente" name="prix_vente">

                                    
                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                </div>
                            </div>
                            
                            
                            </form>
                </div>
            </div>
        </div>
    </div>

    
</x-app-layout>