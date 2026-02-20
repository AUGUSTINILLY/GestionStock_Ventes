<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ravitaillent du Produit {{$produit->nom}}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    
                    <form method="POST" action="{{ route('ravitaillementProduit', $produit->id) }}">
                        @csrf

                        <div class="row mb-3">
                            <div class="col">
                                <input type="text" name="fournisseur" class="form-control" placeholder="Nom du fournisseur" required>
                            </div>
                            <div class="col">
                                <input type="text" name="numeroFournisseur" class="form-control" placeholder="Numéro fournisseur">
                            </div>
                            
                        </div>

                        

                        <div class="row mb-3">
                            <div class="col">
                                <input type="date" name="date_ravitaillement" class="form-control" value="{{ date('Y-m-d') }}">
                            </div>

                            <div class="col">
                                <input type="number" id="quantite" class="form-control" placeholder="Quantité">
                            </div>

                            
                        </div>

                        

                        <button type="submit" class="btn btn-success">Enregistrer le ravitaillement</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
