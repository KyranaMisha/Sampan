<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    protected $fillable = [
        'kapal_id',
        'rute_id',
        'tanggal',
        'jam_keberangkatan',
        'kursi_tersedia',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function kapal(): BelongsTo
    {
        return $this->belongsTo(Kapal::class, 'kapal_id');
    }

    public function rute(): BelongsTo
    {
        return $this->belongsTo(Rute::class, 'rute_id');
    }

    public function booking(): HasMany
    {
        return $this->hasMany(Booking::class, 'jadwal_id');
    }
}
