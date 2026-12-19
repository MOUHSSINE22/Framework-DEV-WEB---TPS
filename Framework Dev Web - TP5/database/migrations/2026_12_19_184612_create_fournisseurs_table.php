<?php

use Illuminate\Database\Migrations\Migration;   // Classe de base des migrations
use Illuminate\Database\Schema\Blueprint;        // Objet qui décrit les colonnes d'une table
use Illuminate\Support\Facades\Schema;           // Façade pour créer / modifier / supprimer des tables

// Classe anonyme : Laravel l'exécute quand on lance php artisan migrate
return new class extends Migration
{
    // up() : ce qui est fait quand on applique la migration (création de la table)
    public function up(): void
    {
        Schema::create('fournisseurs', function (Blueprint $table) {
            // Clé primaire "id" : entier auto-incrémenté (1, 2, 3...)
            $table->id();
            // Nom du fournisseur : VARCHAR(255)
            $table->string('nom');
            // Ville du fournisseur : VARCHAR(255)
            $table->string('ville');
            // Ajoute created_at et updated_at, remplies automatiquement par Eloquent
            $table->timestamps();
        });
    }

    // down() : annule up() en supprimant la table (utilisé par migrate:rollback)
    public function down(): void
    {
        Schema::dropIfExists('fournisseurs');
    }
};