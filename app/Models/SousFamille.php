<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class SousFamille extends Model
{
    protected $fillable = [
        'api_id',
        'famille_id',
        'libelle',
    ];

    public function famille(): BelongsTo
    {
        return $this->belongsTo(Famille::class);
    }
}
