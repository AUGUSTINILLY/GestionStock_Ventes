<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestion des Catégories') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCat">
                                Ajouter
                            </button>

                        </div>
                        <div>
                            <h3>Total : {{$nbrCat}}</h3>
                        </div>
                        {{-- FILTRE PAR NOM --}}
                        <form method="GET" class="d-flex">
                            <input type="text"
                                name="category"
                                value="{{$categoriesFiltres}}"
                                placeholder="Filtrer par nom"
                                class="form-control form-control-sm me-2">
                            <button class="btn btn-sm btn-secondary">Filtrer</button>
                        </form>
                    </div>

                    <table class="table table-bordered mt-3">
                        <thead class="table-success">
                            <tr>
                                <th>ID</th>
                                <th>NOM</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($categories as $cat)
                                <tr>
                                    <td>{{ $cat->id }}</td>
                                    <td>{{ $cat->nom }}</td>
                                    <td>{{ $cat->created_at }}</td>
                                    <td>
                                        <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modifier{{ $cat->id }}">
                                            Modifier
                                        </button>

                                        <button class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#supprimer{{ $cat->id }}">
                                            Supprimer
                                        </button>
                                    </td>
                                    
                                </tr>
                                        <!-- MODAL MODIFIER -->
                                        <div class="modal fade" id="modifier{{ $cat->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Modifier la catégorie</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <form method="POST" action="{{ route('updatecategorie', $cat->id) }}">
                                                        @csrf
                                                        @method('PUT')

                                                        <div class="modal-body">

                                                            <div class="mb-3">
                                                                <label>Nom</label>
                                                                <input name="nom" type="text"
                                                                    class="form-control"
                                                                    value="{{ $cat->nom }}"
                                                                    required>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label>Description</label>
                                                                
                                                                <textarea class="form-control" name="description" id="description" cols="30" rows="2" value="{{ $cat->description }}">{{ $cat->description }}</textarea>
                                                            </div>

                                                        </div>

                                                        <div class="modal-footer">
                                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                            <button class="btn btn-success">Mettre à jour</button>
                                                        </div>

                                                    </form>

                                                </div>
                                            </div>
                                        </div>

                                        <!-- MODAL SUPPRIMER -->
                                        <div class="modal fade" id="supprimer{{ $cat->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">

                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title">Confirmation</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <form method="POST" action="{{ route('deletecategorie', $cat->id) }}">
                                                        @csrf
                                                        @method('DELETE')

                                                        <div class="modal-body">
                                                            Voulez-vous vraiment supprimer la catégorie :
                                                            <strong>{{ $cat->nom }}</strong> ?
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                            <button class="btn btn-danger">Supprimer</button>
                                                        </div>

                                                    </form>

                                                </div>
                                            </div>
                                        </div>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-3">
                        
                    </div>

                    <!-- MODAL AJOUTER -->
                    <div class="modal fade" id="modalCat" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title">Ajouter une catégorie</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <form method="POST" action="{{ route('storecategories') }}">
                                    @csrf

                                    <div class="modal-body">

                                        <div class="mb-3">
                                            <label>Nom</label>
                                            <input name="nom" type="text" class="form-control" required>
                                        </div>

                                        <div class="mb-3">
                                            <label>Description</label>
                                            <input name="description" type="text" class="form-control">
                                        </div>

                                    </div>

                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button class="btn btn-success">Enregistrer</button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>


                    


                </div>
                </div>
            </div>
        </div>
    </div>

    
</x-app-layout>
