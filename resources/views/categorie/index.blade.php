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
                    <div class="row">
                        <div class="col">
                            <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCat">
                                Ajouter                
                            </a>
                        </div>
                        
                        <div class="col">
                            <form method="GET" action="{{ route('liste_categorie') }}" class="mb-3">
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Rechercher par le nom..."
                                >
                                <button type="submit">Rechercher</button>
                            </form>
                        </div>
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
                                        <a href="#"
                                        class="btn btn-success btn-sm">
                                            Voir
                                        </a>
                                            

                                    </td>
                                    
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-3">
                        
                    </div>
                    <div class="modal fade" id="modalCat" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Ajouter une Catégorie</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form  method="post" enctype="multipart/form-data" action="{{route('storecategories')}}">
                                    @csrf
                                    <div class="row">
                                        <div class="mb-3">
                                            <label for="nom" class="form-label">Nom</label>
                                            <input name="nom" type="text" class="form-control" placeholder="intitulé de la catégorie">
                                        </div>
                                        <div class="mb-3">
                                            <label for="description" class="form-label">Description</label>
                                            <input name="description" type="text" class="form-control" placeholder="intitulé de la catégorie">
                                        </div>
                                        
                                        <button class="btn btn-success" type="submit" >Enregistrer</button>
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

@extends('layoutApp')
@section('content')
    

@endsection
