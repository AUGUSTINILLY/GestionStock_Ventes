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
use Spatie\FlareClient\View;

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

        $nbrProduit = $produits->count();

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

        return view('produits.index', compact('produits', 'produitFiltre', 'categories', 'nbrProduit'));

        
    }


    public function index(Request $request)
    {
        $produitFiltre = $request->produit;

        $produits = Produit::with('categorie')
            ->when($produitFiltre, function ($query) use ($produitFiltre) {
                $query->where('nom', 'like', "%$produitFiltre%");
            })
            ->get();

        $nbrProduit = $produits->count();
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

        return view('produits.index', compact('produits', 'produitFiltre', 'nbrProduit'));
    }


    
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
        $categories= Categorie::all();
        $produit = Produit::findOrFail($id);
        return view('produits.details', compact('produit','categories'));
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

    public function stockFaible(Request $request){
        $categories = Categorie::all();
        $stockFaible = DB::table('produits')
            ->leftJoin('ravitaillement_produit as r', 'produits.id', '=', 'r.produit_id')
            ->leftJoin('vente_produit as v', 'produits.id', '=', 'v.produit_id')
            ->select(
                'produits.id',
                DB::raw('COALESCE(SUM(r.quantite),0) - COALESCE(SUM(v.quantite),0) as stock')
            )
            ->groupBy('produits.id')
            ->having('stock', '<=', 10)
            ->count();

        $produitsFaibles = Produit::with('categorie')->get()->filter(fn ($p) => $p->stock_disponible <= 5);

        // Calcul stock actuel pour chaque produit
        foreach ($produitsFaibles as $produit) {

            $entrees = DB::table('ravitaillement_produit')
                ->where('produit_id', $produit->id)
                ->sum('quantite');

            $sorties = DB::table('vente_produit')
                ->where('produit_id', $produit->id)
                ->sum('quantite');

            $produit->stock_actuel = $entrees - $sorties;
        }


        return view('produits.stockFaible', compact('produitsFaibles', 'stockFaible', 'categories'));
    }

}
