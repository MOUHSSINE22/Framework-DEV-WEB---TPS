<?php

// Namespace : "adresse" de la classe dans le projet, correspond au dossier app/Http/Controllers
namespace App\Http\Controllers;
// Import des modèles pour pouvoir écrire Fournisseur::all() dans les méthodes
use App\Models\Fournisseur;
use App\Models\Article;
use App\Models\Client;
use App\Models\Commande;

// PageController hérite de la classe de base Controller fournie par Laravel
class PageController extends Controller
{
    // Méthode appelée par la route "/" : renvoie simplement la vue accueil
    public function accueil()
    {
        return view('accueil');
    }

    // Méthode appelée par la route "/services"
    public function services()
    {
        // Tableau PHP simple : les données qu'on veut afficher dans la vue
        $services = ['Création de sites web', 'Applications Laravel',
                     'Maintenance informatique'];

        // compact('services') crée ['services' => $services]
        // La vue pourra donc utiliser une variable $services
        return view('services', compact('services'));
    }

    // Méthode appelée par la route "/contact"
    public function contact()
    {
        return view('contact');
    }


   public function fournisseurs()
{
    // withCount('articles') ajoute à chaque fournisseur un attribut articles_count
    // (nombre d'articles calculé par MySQL, sans charger les articles eux-mêmes)
    $fournisseurs = Fournisseur::withCount('articles')->get();
    return view('fournisseurs', compact('fournisseurs'));
}

public function articles()
{
    // with('fournisseur') charge tous les fournisseurs en UNE requête (eager loading)
    // Sans with(), Laravel ferait une requête par article dans la boucle (problème N+1)
    $articles = Article::with('fournisseur')->get();
    return view('articles', compact('articles'));
}

public function clients()
{
    // Ajoute commandes_count à chaque client
    $clients = Client::withCount('commandes')->get();
    return view('clients', compact('clients'));
}

public function commandes()
{
    // Charge le client associé à chaque commande en une seule requête
    $commandes = Commande::with('clientAssocie')->get();
    return view('commandes', compact('commandes'));
}
}