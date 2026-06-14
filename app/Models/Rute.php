<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rute extends Model
{
    protected $table = 'rute';

    protected $fillable = [
        'pelabuhan_asal',
        'pelabuhan_tujuan',
    ];

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'rute_id');
    }

    public function tarif(): HasMany
    {
        return $this->hasMany(Tarif::class, 'rute_id');
    }
}
