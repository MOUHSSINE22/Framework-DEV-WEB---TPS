{{-- Vue Accueil (TP01) : page HTML complète, sans layout commun pour l'instant --}}
{{-- Le suffixe .blade.php indique que Laravel traite ce fichier avec le moteur Blade --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    {{-- viewport : adapte l'affichage à la largeur de l'écran (mobile) --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Mon site Laravel</title>
    <style>
        /* Police simple, pas de marge autour de la page, fond gris-bleu clair */
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f7fb; }
        /* Barre de menu bleu foncé */
        nav { background: #173b5d; padding: 18px 32px; }
        /* Liens du menu en blanc, sans soulignement */
        nav a { color: white; margin-right: 22px; text-decoration: none; }
        /* Bloc central blanc, centré, aux coins arrondis */
        main { max-width: 760px; margin: 70px auto; padding: 30px;
               background: white; border-radius: 12px; text-align: center; }
        h1 { color: #173b5d; }
        /* Lien affiché comme un bouton */
        .bouton { display: inline-block; margin-top: 18px; padding: 12px 20px;
                  background: #1681a5; color: white; text-decoration: none;
                  border-radius: 6px; }
    </style>
</head>
<body>
    {{-- Menu : liens écrits en dur (les routes nommées arrivent au TP02) --}}
    <nav><a href="/">Accueil</a><a href="/contact">Contact</a></nav>
    <main>
        <h1>Bienvenue sur mon site Laravel</h1>
        <p>Ceci est ma première page web réalisée avec Laravel.</p>
        <a class="bouton" href="/contact">Nous contacter</a>
    </main>
</body>
</html>