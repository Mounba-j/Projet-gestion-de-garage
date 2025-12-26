<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicule extends Model
{
    protected $table = 'vehicules';
    protected $fillable = ['marque', 'modele', 'immatriculation'];
    public $timestamps = false;
    
    public function reparations(): HasMany
    {
        return $this->hasMany(Reparation::class, 'vehicules_id');
    }
}
