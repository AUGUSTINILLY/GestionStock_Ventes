<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    //
    public function index(){
        $categories= Categorie::all();

        return view('categorie.index', compact('categories'));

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
    public function updateCat(){
        
    }
    public function deleteCat(){
        
    }
    public function historiqueCat(){
        
    }
}
