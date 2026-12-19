<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('commandes', function (Blueprint $table) {
        // client_id : référence vers clients.id, vide au départ pour garder les 3 commandes
        // restrictOnDelete() : on ne peut pas supprimer un client qui a des commandes
        $table->foreignId('client_id')->nullable()
              ->constrained('clients')->restrictOnDelete();
    });
}

public function down(): void
{
    Schema::table('commandes', function (Blueprint $table) {
        $table->dropConstrainedForeignId('client_id');
    });
}
};
