<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = [
        'n_enreg',
        'num_facture',
        'supplier_id',
        'structure_receptrice',
        'etat',
        'conformite_interne',
        'montant_ht',
        'tva_percentage',
        'taxe',
        'penalite_ttc',
        'date_facture',
        'date_reception',
        'date_trans_stru',
        'date_recep_dfccg',
        'date_comptabilisation',
        'date_trans_finance',
        'n_ov',
        'date_ov',
        'date_depot_ov_banque',
        'file_path',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'montant_ht' => 'decimal:2',
            'tva_percentage' => 'decimal:2',
            'tva_value' => 'decimal:2',
            'taxe' => 'decimal:2',
            'penalite_ttc' => 'decimal:2',
            'montant_ttc' => 'decimal:2',
            'conformite_interne' => 'boolean',
            'date_facture' => 'date',
            'date_reception' => 'date',
            'date_trans_stru' => 'date',
            'date_recep_dfccg' => 'date',
            'date_comptabilisation' => 'date',
            'date_trans_finance' => 'date',
            'date_ov' => 'date',
            'date_depot_ov_banque' => 'date',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
