<?php
namespace App\Http\Controllers;
use App\Models\Categorie;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Facades\Storage;
use App\Models\Produit;
use App\Models\Category;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Imports\ProduitsImport;
use Maatwebsite\Excel\Facades\Excel;


class ProduitController extends Controller
{
    //
        // Liste des Articles
    public function Liste_produits(Request $request)
    {

        $categories= Categorie::all();
        $produitFiltre = $request->produit;
        $produits = Produit::with('categorie')
            ->when($produitFiltre, function ($query) use ($produitFiltre) {
                $query->where('nom', 'like', "%$produitFiltre%");
            })
            ->get();

        // Calcul stock actuel pour chaque produit
        foreach ($produits as $produit) {

            $entrees = DB::table('ravitaillement_produit')
                ->where('produit_id', $produit->id)
                ->sum('quantite');

            $sorties = DB::table('vente_produit')
                ->where('produit_id', $produit->id)
                ->sum('quantite');

            $produit->stock_actuel = $entrees - $sorties;
        }

        return view('produits.index', compact('produits', 'produitFiltre', 'categories'));

        
    }


    public function index(Request $request)
    {
        $produitFiltre = $request->produit;

        $produits = Produit::with('categorie')
            ->when($produitFiltre, function ($query) use ($produitFiltre) {
                $query->where('nom', 'like', "%$produitFiltre%");
            })
            ->get();

        // Calcul stock actuel pour chaque produit
        foreach ($produits as $produit) {

            $entrees = DB::table('ravitaillement_produit')
                ->where('produit_id', $produit->id)
                ->sum('quantite');

            $sorties = DB::table('vente_produit')
                ->where('produit_id', $produit->id)
                ->sum('quantite');

            $produit->stock_actuel = $entrees - $sorties;
        }

        return view('produits.index', compact('produits', 'produitFiltre'));
    }


    // Présentation des Articles
    //public function afficheArticles(){
    //    $articles = Article::with('categorie')->get();
    //    return view('articles.afficheArticles', compact('articles'));
    //}
    
    //Ajout d'article
    public function create_produit()
    {
        $categories= Categorie::all();

        return view('produits.ajout', compact('categories'));
        
    }

    public function store_produit(Request $request)
    {
        $request->validate([
            'categorie_id' => 'required|exists:categories,id',
            'nom' => 'required',
            'prix_achat' => 'required|numeric',
            'prix_vente' => 'required|numeric',
        ]);

        
        Produit::create([
            'categorie_id' => $request->categorie_id,
            'nom' => $request->nom,
            'prix_achat' => $request->prix_achat,
            'prix_vente' => $request->prix_vente,
        ]);

        return redirect()->back()->with('success', 'Produit ajouté avec succès');
    }
    //Détails d'un article
    public function details_produit($id){
        $produit = Produit::findOrFail($id);
        return view('produits.details', compact('produit'));
    }
    //modifier un Article
    public function modifier_produit($id){
        $categories= Categorie::all();

        $produit = Produit::findOrFail($id);
        return view('produits.edit', compact('produit','categories'));
    }

    public function update_produit(Request $request, $id)
    {
        $produit = Produit::findOrFail($id);

        $request->validate([
            'categorie_id' => 'required|exists:categories,id',
            'nom' => 'required',
            'prix_achat' => 'required|numeric',
            'prix_vente' => 'required|numeric',
        ]);

        // Mise à jour des champs texte
        $produit->categorie_id = $request->categorie_id;
        $produit->nom = $request->nom;
        $produit->prix_achat = $request->prix_achat;
        $produit->prix_vente = $request->prix_vente;
        
        

        $produit->save();

        return redirect()->route('liste_produits')->with('success', 'Produit modifié avec succès');
    }

    // Supprimer un Article
    public function supprimer_produit($id){
        $produit = Produit::findOrFail($id);
        $produit->delete();
        return redirect()->route('liste_produits')->with('succes','Produit supprimé avec succès');
    }

    public function dashbordTab()
    {
        /* ================= VENTES ================= */
        $nbVentes = Vente::count();

        $totalVente = Vente::sum('total');

        /* ================= DÉPENSES ================= */
        $totalDepenses = DB::table('ravitaillement_produit')
            ->join('produits', 'produits.id', '=', 'ravitaillement_produit.produit_id')
            ->select(DB::raw('SUM(ravitaillement_produit.quantite * produits.prix_achat) as total'))
            ->value('total') ?? 0;

        /* ================= BÉNÉFICE ================= */
        $totalBenefice = $totalVente - $totalDepenses;

        /* ================= PRODUITS LES PLUS VENDUS ================= */
        $produitsPlusVendus = DB::table('vente_produit')
            ->join('produits', 'produits.id', '=', 'vente_produit.produit_id')
            ->select(
                'produits.nom',
                DB::raw('SUM(vente_produit.quantite) as total_vendu')
            )
            ->groupBy('produits.nom')
            ->orderByDesc('total_vendu')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            'nbVentes',
            'totalVente',
            'totalDepenses',
            'totalBenefice',
            'produitsPlusVendus'
        ));
    }


    public function formImport()
    {
        return view('produits.import');
    }


    public function import(Request $request)
    {
        $request->validate([
            'fichier' => 'required|file|mimes:xlsx,xls'
        ]);

        Excel::import(new ProduitsImport, $request->file('fichier'));

        return redirect()->route('liste_produits')
            ->with('success', 'Produits importés avec succès');
    }

}
