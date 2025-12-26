<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Technicien extends Model
{
    protected $table = 'techniciens';
    protected $fillable = ['nom', 'prenom'];
    public $timestamps = false;
    
    public function getFullNameAttribute(): string
    {
        return "{$this->prenom} {$this->nom}";
    }

    public function reparations(): BelongsToMany
    {
        return $this->belongsToMany(Reparation::class, 'reparation_technicien', 'technicien_id', 'reparation_id');
    }
}
