<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kapal extends Model
{
    protected $table = 'kapal';

    protected $fillable = [
        'nama_kapal',
        'kapasitas_penumpang',
    ];

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'kapal_id');
    }

    public function tarif(): HasOne
    {
        return $this->hasOne(Tarif::class, 'kapal_id');
    }
}
