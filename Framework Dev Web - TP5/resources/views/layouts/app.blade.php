{{-- Layout commun : squelette HTML partagé par toutes les pages --}}
{{-- Chaque page "hérite" de ce fichier avec @extends('layouts.app') --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- @yield('title', ...) : zone remplie par @section('title') de chaque page --}}
    {{-- Le deuxième argument est la valeur par défaut si la page ne définit pas de titre --}}
    <title>@yield('title', 'Mon site Laravel')</title>
    <style>
        /* Styles écrits une seule fois ici, appliqués à toutes les pages */
        body { margin: 0; font-family: Arial, sans-serif; background: #f4f7fb; color: #18324a; }
        header { background: #1e3a5f; color: white; padding: 18px 8%; }
        nav a { color: white; margin-right: 22px; text-decoration: none; }
        /* Souligne le lien au survol de la souris */
        nav a:hover { text-decoration: underline; }
        main { max-width: 850px; margin: 36px auto; padding: 28px;
               background: white; border-radius: 12px; }
        .btn { display: inline-block; padding: 11px 16px; background: #1876a3;
               color: white; text-decoration: none; border-radius: 6px; }
        footer { text-align: center; color: #607080; padding: 24px; }
        /* Tableau sur toute la largeur, bordures fusionnées en un seul trait */
table { width: 100%; border-collapse: collapse; margin-top: 16px; background: white; }
/* Bordure grise légère et espace intérieur dans chaque cellule */
th, td { border: 1px solid #d7dfe8; padding: 10px; text-align: left; }
/* En-tête bleu foncé, texte blanc */
th { background: #1E3A5F; color: white; }
/* Une ligne sur deux légèrement colorée (lignes alternées) */
tbody tr:nth-child(even) { background: #f2f6fa; }
h1 { color: #1E3A5F; }
    </style>
</head>
<body>
    <header>
        <h2>Mon premier site Laravel</h2>
        <nav display: inline-block; margin: 5px 10px;>
            {{-- route('nom') génère l'URL à partir du NOM de la route (défini dans web.php avec ->name()) --}}
            {{-- Avantage : si l'URL change un jour, les liens restent corrects --}}
            <a href="{{ route('accueil') }}">Accueil</a>
            <a href="{{ route('services') }}">Services</a>
            <a href="{{ route('contact') }}">Contact</a>
            {{-- Nouveaux liens du menu, visibles sur toutes les pages grâce au layout --}}
<a href="{{ route('fournisseurs') }}">Fournisseurs</a>
<a href="{{ route('articles') }}">Articles</a>
<a href="{{ route('clients') }}">Clients</a>
<a href="{{ route('commandes') }}">Commandes</a>
        </nav>
    </header>

    {{-- Zone principale : remplie par @section('content') de chaque page --}}
    <main>@yield('content')</main>

    <footer>TP02 Laravel — Site pédagogique</footer>
</body>
</html>