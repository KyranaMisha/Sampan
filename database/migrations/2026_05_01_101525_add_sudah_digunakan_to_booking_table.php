<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking', function (Blueprint $table) {
            // Apakah tiket sudah di-scan saat boarding
            $table->boolean('sudah_digunakan')
                  ->default(false)
                  ->after('qr_code_path');

            // Waktu scan dilakukan (nullable karena belum tentu sudah scan)
            $table->timestamp('digunakan_pada')
                  ->nullable()
                  ->after('sudah_digunakan');
        });
    }

    public function down(): void
    {
        Schema::table('booking', function (Blueprint $table) {
            $table->dropColumn(['sudah_digunakan', 'digunakan_pada']);
        });
    }
};
