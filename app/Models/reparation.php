<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Reparation extends Model
{
    protected $table = 'reparation';
    protected $fillable = ['vehicules_id', 'date', 'description'];
    public $timestamps = false;
    
    public function vehicule(): BelongsTo
    {
        return $this->belongsTo(Vehicule::class, 'vehicules_id');
    }

    public function techniciens(): BelongsToMany
    {
        return $this->belongsToMany(Technicien::class, 'reparation_technicien', 'reparation_id', 'technicien_id');
    }
}
