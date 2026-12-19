<?php

namespace App\Models;                          // Dossier app/Models

use Illuminate\Database\Eloquent\Model;        // Classe de base de tous les modèles Eloquent

// Un modèle = une table ; un objet Fournisseur = une ligne de la table
class Fournisseur extends Model
{
    // Nom de la table liée à ce modèle (Laravel le devine, mais on l'écrit explicitement)
    protected $table = 'fournisseurs';

    // Colonnes autorisées dans Fournisseur::create([...]) (protection "mass assignment")
    // id et timestamps ne sont pas listés : ils sont gérés automatiquement
    protected $fillable = ['nom', 'ville'];

    public function articles()
{
    return $this->hasMany(Article::class, 'fournisseur_id');
}
}