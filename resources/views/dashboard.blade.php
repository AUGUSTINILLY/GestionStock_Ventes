<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card text-bg-primary">
                                <div class="card-body">
                                    <h6>Ventes enregistrées</h6>
                                    <h3>VENTE</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card text-bg-success">
                                <div class="card-body">
                                    <h6>Chiffre d'affaires</h6>
                                    <h3>2000 FCFA</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card text-bg-danger">
                                <div class="card-body">
                                    <h6>Dépenses</h6>
                                    <h3>50000 FCFA</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card text-bg-warning">
                                <div class="card-body">
                                    <h6>Bénéfice</h6>
                                    <h3>20000 FCFA</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

    
</x-app-layout>
