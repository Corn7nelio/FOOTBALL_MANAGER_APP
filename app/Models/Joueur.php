<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Joueur extends Model
{
    protected $fillable = [
        'nom',
        'age',
        'taille',
        'poids',
        'photo',
        'equipe_id'
    ];
    public function equipe(): BelongsTo
    {
        return $this->belongsTo(Equipe::class);
    }

    public function buts(): HasMany
    {
        return $this->hasMany(But::class);
    }
}
