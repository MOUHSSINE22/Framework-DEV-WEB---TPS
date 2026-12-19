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
       Schema::create('articles', function (Blueprint $table) {
    $table->id();                        // Clé primaire auto-incrémentée
    $table->string('designation');       // Nom de l'article (Clavier, Souris...)
    // DECIMAL(10,2) : 10 chiffres au total dont 2 après la virgule
    // On évite float pour un prix, car float peut créer des erreurs d'arrondi
    $table->decimal('prix', 10, 2);
    // Entier non signé : un stock ne peut pas être négatif
    $table->unsignedInteger('stock');
    $table->timestamps();                // created_at et updated_at
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
