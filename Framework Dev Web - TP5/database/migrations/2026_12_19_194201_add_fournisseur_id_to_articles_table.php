<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    // Schema::table modifie la table articles existante (ses données sont conservées)
    Schema::table('articles', function (Blueprint $table) {
        // foreignId('fournisseur_id') : colonne BIGINT UNSIGNED, même type que fournisseurs.id
        // nullable() : la colonne peut être vide, car les 3 articles existants n'ont pas encore de fournisseur
        // constrained('fournisseurs') : crée la contrainte FOREIGN KEY vers fournisseurs.id
        //   -> impossible d'enregistrer un fournisseur_id qui n'existe pas
        // restrictOnDelete() : interdit de supprimer un fournisseur qui a encore des articles
        $table->foreignId('fournisseur_id')->nullable()
              ->constrained('fournisseurs')->restrictOnDelete();
    });
}

public function down(): void
{
    Schema::table('articles', function (Blueprint $table) {
        // Supprime d'abord la contrainte de clé étrangère, puis la colonne
        $table->dropConstrainedForeignId('fournisseur_id');
    });
}
};
