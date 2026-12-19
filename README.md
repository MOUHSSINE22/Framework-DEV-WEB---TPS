# Framework DEV WEB — TPs Laravel (TP4 & TP5)

Ce dépôt regroupe les travaux pratiques (**TP4** et **TP5**) réalisés avec **Laravel**, ainsi que les captures d'écran illustrant les résultats obtenus.

## Structure du dépôt

* `Framework Dev Web - TP4/` — Projet Laravel du TP4 (`app/`, `database/migrations/`, `resources/views/`, `routes/web.php`, `.env`, `.env.example`).
* `Framework Dev Web - TP5/` — Projet Laravel du TP5, incluant les migrations de relations (`add_fournisseur_id_to_articles_table` et `add_client_id_to_commandes_table`), ainsi que `.env` et `.env.example`.
* `Screenshots/` — Captures d'écran des deux TPs (`Capture 1.jpg` à `Capture 8.jpg`, `TP 4-1.jpg` à `TP 4-15.jpg`, `TP 5-1.jpg` à `TP 5-12.jpg`).

> Note : Le dossier `vendor/` n'est pas versionné afin de garder le dépôt léger ; il s'installe localement avec Composer.

## Installation et démarrage (TP4 ou TP5)

```bash
cd "Framework Dev Web - TP4"   # ou "Framework Dev Web - TP5"
composer install
php artisan key:generate
php artisan migrate
php artisan serve
