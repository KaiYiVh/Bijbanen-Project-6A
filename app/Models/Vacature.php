<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vacature extends Model
{
    protected $table = 'vacature';

    protected $fillable = [
        'branche_id',
        'titel',
        'omschrijving',
        'aantal_uur_per_week',
        'minimumleeftijd',
        'uurloon',
    ];

    public function branche(): BelongsTo
    {
        return $this->belongsTo(Branche::class);
    }
}
