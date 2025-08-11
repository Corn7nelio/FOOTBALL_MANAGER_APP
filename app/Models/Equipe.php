<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipe extends Model
{

    protected $fillable = [
        'name',
        'logo'
    ];

    public function joueurs(): HasMany
    {
        return $this->hasMany(Joueur::class);
    }

    public function matchs()
    {
        return $this->hasMany(Matchs::class, 'equipe_a_id');
    }
}
