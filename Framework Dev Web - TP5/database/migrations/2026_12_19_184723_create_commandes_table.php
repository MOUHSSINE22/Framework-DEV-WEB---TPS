<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
    $table->id();
    // Numéro de commande ; unique() interdit deux commandes avec le même numéro
    $table->string('numero')->unique();
    // Nom du client en simple texte, comme au TP03 : pas encore de clé étrangère
    $table->string('client');
    // Type DATE (AAAA-MM-JJ), sans heure
    $table->date('date');
    // Montant total, même logique que le prix des articles
    $table->decimal('total', 10, 2);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
