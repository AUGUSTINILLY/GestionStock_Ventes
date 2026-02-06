<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nouveau ravitaillement') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <form method="POST" action="{{ route('ravitaillements.store') }}">
                        @csrf

                        <div class="row mb-3">
                            <div class="col">
                                <input type="text" name="fournisseur" class="form-control" placeholder="Nom du fournisseur" required>
                            </div>
                            <div class="col">
                                <input type="text" name="numeroFournisseur" class="form-control" placeholder="Numéro fournisseur">
                            </div>
                            <div class="col">
                                <input type="date" name="date_ravitaillement" class="form-control" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col">
                                <select id="produit_id" class="form-control">
                                    <option value="">-- Choisir produit --</option>
                                    @foreach($produits as $produit)
                                        <option value="{{ $produit->id }}">{{ $produit->nom }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col">
                                <input type="number" id="quantite" class="form-control" placeholder="Quantité">
                            </div>

                            <div class="col">
                                <button type="button" class="btn btn-primary" onclick="ajouterProduit()">Ajouter</button>
                            </div>
                        </div>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Quantité</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="liste-produits"></tbody>
                        </table>

                        <button type="submit" class="btn btn-success">Enregistrer le ravitaillement</button>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        let index = 0;

        function ajouterProduit() {
            let produit = document.getElementById('produit_id');
            let quantite = document.getElementById('quantite');

            if (!produit.value || !quantite.value) {
                alert('Veuillez choisir un produit et une quantité');
                return;
            }

            let table = document.getElementById('liste-produits');

            table.innerHTML += `
                <tr>
                    <td>
                        ${produit.options[produit.selectedIndex].text}
                        <input type="hidden" name="produits[${index}][produit_id]" value="${produit.value}">
                    </td>
                    <td>
                        ${quantite.value}
                        <input type="hidden" name="produits[${index}][quantite]" value="${quantite.value}">
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.parentElement.remove()">X</button>
                    </td>
                </tr>
            `;
            index++;
            quantite.value = '';
        }
    </script>
</x-app-layout>
