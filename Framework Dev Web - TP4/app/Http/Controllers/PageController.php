<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use App\Models\Article;
use App\Models\Client;
use App\Models\Commande;

class PageController extends Controller
{
    public function accueil()
    {
        return view('accueil');
    }

    public function services()
    {
        $services = ['Création de sites web', 'Applications Laravel',
                     'Maintenance informatique'];

        return view('services', compact('services'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function fournisseurs()
    {
        return view('fournisseurs', ['fournisseurs' => Fournisseur::all()]);
    }

    public function articles()
    {
        return view('articles', ['articles' => Article::all()]);
    }

    public function clients()
    {
        return view('clients', ['clients' => Client::all()]);
    }

    public function commandes()
    {
        return view('commandes', ['commandes' => Commande::all()]);
    }
}
