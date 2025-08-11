<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class But extends Model
{
    protected $fillable = [
        'joueur_id',
        'match_id',
        'minute',
        'seconde'
    ];

    public function joueur(): BelongsTo
    {
        return $this->belongsTo(Joueur::class);
    }

    public function match(): BelongsTo
    {
        return $this->belongsTo(Matchs::class);
    }
}
