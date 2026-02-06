<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Période') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    

                    <form method="GET" action="{{ route('inventaire.periodeDate.resultat') }}">
                        <div class="row">
                            <div class="col-md-3">
                                <label>Date début</label>
                                <input type="date" name="date_debut" class="form-control" required>
                            </div>

                            <div class="col-md-3">
                                <label>Date fin</label>
                                <input type="date" name="date_fin" class="form-control" required>
                            </div>

                            <div class="col-md-3 mt-4">
                                <button class="btn btn-primary">Afficher inventaire</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
</x-app-layout>