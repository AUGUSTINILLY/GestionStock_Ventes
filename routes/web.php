<?php

use App\Http\Controllers\CategorieController;
use App\Http\Controllers\InventaireController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RavitaillementController;
use App\Http\Controllers\VenteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Exports\InventaireExport;
use App\Http\Controllers\UserController;
use Maatwebsite\Excel\Facades\Excel;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');



// Le Super Administrateur
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/listUsers', [UserController::class, 'listUsers'])->name('listeUsers');
    Route::get('/editUser/{user}', [UserController::class, 'edit'])->name('editeUser');
    Route::put('/editUser/{user}', [UserController::class, 'update'])->name('updateUser');
    Route::delete('/destroy/{user}', [UserController::class, 'destroy'])->name('destroyUser');
    

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

// L'employeur
Route::middleware(['auth', 'role:admin|employeur'])->group(function () {

    // Categorie
    Route::get('/categories',[CategorieController::class, 'index'])->name('liste_categorie');
    Route::post('categorie/ajout', [CategorieController::class, 'storeCat'])->name('storecategories');

    // Produits
    Route::get('produits/ajout', [ProduitController::class, 'create_produit'])->name('create_produit');
    Route::post('produits/ajout', [ProduitController::class, 'store_produit'])->name('store_produit');
    Route::get('produits/details/{id}', [ProduitController::class, 'details_produit'])->name('details_produit');
    Route::get('produits/modifier/{id}', [ProduitController::class, 'modifier_produit'])->name('modifier_produit');
    Route::post('produits/modifier/{id}', [ProduitController::class, 'update_produit'])->name('update_produit');
    Route::delete('produits/supprimer/{id}', [ProduitController::class, 'supprimer_produit'])->name('supprimer_produit');
    Route::get('/produits/historique/{produit}', [ProduitController::class, 'historique_produit'])->name('historique_produit');

    // Importer des Produits
    Route::get('/produits/import', [ProduitController::class, 'formImport'])->name('produits.import.form');
    Route::post('/produits/import', [ProduitController::class, 'import'])->name('produits.import');


});

//L'employé
Route::middleware(['auth', 'role:admin|employeur|employe'])->group(function () {

    
    // ROUTES PRODUITS
    Route::get('produits', [ProduitController::class, 'Liste_produits'])->name('liste_produits');

    
    /* ===== VENTES ===== */
    Route::get('/ventes', [VenteController::class, 'index'])->name('ventes.index');
    Route::get('/ventes/create', [VenteController::class, 'create'])->name('ventes.create');
    Route::post('/ventes/store', [VenteController::class, 'store'])->name('ventes.store');
    Route::get('/ventes/{id}/recu', [VenteController::class, 'recu'])->name('ventes.recu');
    
    //Les Créenciers
    Route::get('/creanciers', [VenteController::class, 'creanciers'])->name('creanciers.index');
    Route::get('/creanciers/{vente}/payer', [VenteController::class, 'formPaiement'])->name('creanciers.payer');
    Route::post('/creanciers/{vente}/payer', [VenteController::class, 'payerCredit'])->name('creanciers.payer.store');


    /* ===== RAVITAILLEMENT ===== */
    Route::get('/ravitaillements/create', [RavitaillementController::class, 'create'])->name('ravitaillements.create');
    Route::post('/ravitaillements/store', [RavitaillementController::class, 'store'])->name('ravitaillements.store');
    Route::get('/ravitaillements', [RavitaillementController::class, 'index'])->name('ravitaillements.index');

    // Les inventaires
    Route::get('/inventaire', [InventaireController::class, 'index'])->name('inventaire.index');
    Route::get('/fonction', [InventaireController::class, 'fonction'])->name('fonction');
    Route::get('/formPeriode', [InventaireController::class, 'formPeriode'])->name('formPeriode');
    Route::get('/inventaireParPeriode', [InventaireController::class, 'inventaireParPeriode'])->name('inventaireParPeriode');

    Route::get('/inventaire/periode', [InventaireController::class, 'formPeriode'])->name('inventaire.periode.form');

    Route::get('/inventaire/periode/resultat', [InventaireController::class, 'inventaireParPeriode'])->name('inventaire.periode.resultat');



    Route::get('/inventaire/periodeDate', [InventaireController::class, 'formPeriodeDate'])->name('inventaire.periodeDate.form');

    Route::get('/inventaire/periodeDate/resultat', [InventaireController::class, 'inventairePeriodeDate'])->name('inventaire.periodeDate.resultat');



    Route::get('/inventaire/export/excel', function () {
        return Excel::download(new InventaireExport, 'inventaire.xlsx');
    })->name('inventaire.export.excel');

});

require __DIR__.'/auth.php';
