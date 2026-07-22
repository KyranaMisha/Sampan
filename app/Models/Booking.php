<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $table = 'booking';

    protected $fillable = [
        'kode_booking',
        'nama_penumpang',
        'detail_penumpang',
        'no_hp',
        'jumlah_tiket',
        'total_harga',
        'jadwal_id',
        'tanggal_booking',
        'status_pembayaran',
        'qr_code_path',
        'sudah_digunakan',
        'digunakan_pada',
    ];

    protected $casts = [
        'tanggal_booking'  => 'date',
        'total_harga'      => 'decimal:2',
        'sudah_digunakan'  => 'boolean',
        'digunakan_pada'   => 'datetime',
        'detail_penumpang' => 'array', // Cast JSON to array
    ];

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }
}
