<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Courrier extends Model
{
    protected $fillable = [
        'nature',
        'n_enreg',
        'reference_note',
        'objet',
        'structure_emettrice',
        'date_arrivee',
        'date_note',
        'observation',
        'file_path',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'date_arrivee' => 'date',
            'date_note' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
