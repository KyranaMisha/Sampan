<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tarif extends Model
{
    protected $table = 'tarif';

    protected $fillable = [
        'kapal_id',      // berubah dari rute_id
        'harga_tiket',
    ];

    protected $casts = [
        'harga_tiket' => 'decimal:2',
    ];

    /**
     * Tarif milik satu kapal.
     */
    public function kapal(): BelongsTo
    {
        return $this->belongsTo(Kapal::class, 'kapal_id');
    }
}
