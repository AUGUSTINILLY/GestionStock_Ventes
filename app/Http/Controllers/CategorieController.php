<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    //
    public function index(Request $request){

        $categoriesFiltres = $request->category;
        
        $categories= Categorie::query()
            ->when($categoriesFiltres, function ($query) use ($categoriesFiltres) {
                $query->where('nom', 'like', "%$categoriesFiltres%");
            })
            ->get();
        $nbrCat = $categories->count();
        return view('categorie.index', compact('categories', 'categoriesFiltres', 'nbrCat'));

    }
    public function creerCat(){
        
    }
    public function storeCat(Request $request){
        $request->validate([
            'nom' => 'required',
            'description' => 'required',
        ]);

        Categorie::create([
            'nom' => $request->nom,
            'description' => $request->description,
        ]);
        return redirect()->back()->with('success', 'Categorie enregistrée avec succès !');
    }
    public function detailsCat(){
            
    }
    public function modifierCat(){
        
    }
    public function updateCat(Request $request, $id){
        $categorie = Categorie::findorfail($id);
        $request->validate([
            'nom' => 'required',
            'description' => 'required',
        ]);
        $categorie->nom = $request->nom;
        $categorie->description = $request->description;

        $categorie->save();

        return redirect()->back()->with('success', 'Categorie modifié avec succès !');

    }
    public function deleteCat($id){
        $categorie = Categorie::findorfail($id);
        $categorie->delete();
        return redirect()->back()->with('success', 'Categorie modifié avec succès !');

    }
    public function historiqueCat(){
        
    }
}
