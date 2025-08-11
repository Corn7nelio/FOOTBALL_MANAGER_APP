<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Matchs extends Model
{

    protected $fillable = [
        'date',
        'lieu',
        'equipe_a_id',
        'equipe_b_id',
        'score_a',
        'score_b',
        'statut'
    ];
    public function equipeA(): BelongsTo
    {
        return $this->belongsTo(Equipe::class, 'equipe_a_id');
    }

    public function equipeB(): BelongsTo
    {
        return $this->belongsTo(Equipe::class, 'equipe_b_id');
    }

    public function buts(): HasMany
    {
        return $this->hasMany(But::class);
    }
}
