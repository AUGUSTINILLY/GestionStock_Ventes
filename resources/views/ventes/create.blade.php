<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nouvelle Vente') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($errors->any())
                        <div class="alert alert-danger"> {{ $errors->first() }}</div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('ventes.store') }}">
                        @csrf

                        <div class="row mb-3">
                            <div class="col">
                                <input type="text" name="numClient" class="form-control" placeholder="Nom du client">
                            </div>
                            <div class="col">
                                <input type="text" name="numeroClient" class="form-control" placeholder="Numéro du client">
                            </div>
                            <div class="col">
                                <input type="date" name="date_vente" class="form-control" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col">
                                <select id="produit_id" class="form-control">
                                    <option value="">-- Choisir produit --</option>
                                    @foreach($produits as $produit)
                                        <option value="{{ $produit->id }}" data-prix="{{ $produit->prix_vente }}">{{ $produit->nom }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col">
                                <input type="number" id="quantite" class="form-control" placeholder="Quantité">
                            </div>

                            <div class="col">
                                <button type="button" class="btn btn-primary" onclick="ajouterProduit()">Ajouter</button>
                            </div>
                        </div><br><br>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Quantité</th>
                                    <th>Prix Unitaire</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="liste-produits"></tbody>
                        </table>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                        <input type="number" name="montant_paye" class="form-control" placeholder="Montant payé (avance) : ">
                        </div>
                        <div>
                            Total : <strong><span id="total">0</span> FCFA</strong>
                            <input type="hidden" name="total" id="total_input">

                        </div>
                        </div>
                        <button type="submit" class="btn btn-success">Enregistrer la vente</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

<script>
let index = 0;
let total = 0;

function ajouterProduit() {
    let produitSelect = document.getElementById('produit_id');
    let quantiteInput = document.getElementById('quantite');

    if (!produitSelect.value || !quantiteInput.value) {
        alert('Veuillez choisir un produit et une quantité');
        return;
    }

    let prix = parseInt(
        produitSelect.options[produitSelect.selectedIndex].dataset.prix
    );
    let quantite = parseInt(quantiteInput.value);
    let sousTotal = prix * quantite;

    total += sousTotal;
    document.getElementById('total').innerText = total;
    document.getElementById('total_input').value = total;

    let table = document.getElementById('liste-produits');

    table.innerHTML += `
        <tr data-soustotal="${sousTotal}">
            <td>
                ${produitSelect.options[produitSelect.selectedIndex].text}
                <input type="hidden" name="produits[${index}][produit_id]" value="${produitSelect.value}">
            </td>
            <td>
                ${quantite}
                <input type="hidden" name="produits[${index}][quantite]" value="${quantite}">
            </td>
            <td>
                ${prix} FCFA
                <input type="hidden" name="produits[${index}][prix]" value="${prix}">
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm" onclick="supprimerProduit(this)">X</button>
            </td>
        </tr>
    `;

    index++;
    quantiteInput.value = '';
}

function supprimerProduit(btn) {
    let row = btn.closest('tr');
    let sousTotal = parseInt(row.dataset.soustotal);

    total -= sousTotal;
    document.getElementById('total').innerText = total;
    document.getElementById('total_input').value = total;

    row.remove();
}
</script>

<!--script>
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
</script-->
    
</x-app-layout>

