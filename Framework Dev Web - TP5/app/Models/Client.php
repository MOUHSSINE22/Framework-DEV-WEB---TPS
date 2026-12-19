<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table = 'clients';
protected $fillable = ['nom', 'ville', 'email'];

// Un client passe plusieurs commandes
public function commandes()
{
    return $this->hasMany(Commande::class, 'client_id');
}

}
