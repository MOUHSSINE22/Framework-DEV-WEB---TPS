<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $table = 'commandes';

protected $fillable = ['numero', 'client', 'date', 'total', 'client_id'];

// La commande appartient à un client
// Nom clientAssocie (et non client) : une colonne texte "client" existe déjà,
// et $commande->client renverrait cette colonne au lieu de la relation
public function clientAssocie()
{
    return $this->belongsTo(Client::class, 'client_id');
}


}
