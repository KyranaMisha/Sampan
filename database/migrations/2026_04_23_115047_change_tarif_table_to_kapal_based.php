<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // WAJIB: Kosongkan tabel tarif dulu sebelum ubah struktur.
        // Data lama tidak bisa dipertahankan karena relasi berubah
        // dari rute_id ke kapal_id.
        // ============================================================
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('tarif')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        Schema::table('tarif', function (Blueprint $table) {
            // Hapus foreign key lama ke rute
            $table->dropForeign(['rute_id']);
            $table->dropColumn('rute_id');

            // Tambah kolom kapal_id
            // unique: satu kapal hanya boleh punya satu tarif
            $table->foreignId('kapal_id')
                  ->after('id')
                  ->unique()
                  ->constrained('kapal')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('tarif')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        Schema::table('tarif', function (Blueprint $table) {
            $table->dropForeign(['kapal_id']);
            $table->dropUnique(['kapal_id']);
            $table->dropColumn('kapal_id');

            $table->foreignId('rute_id')
                  ->after('id')
                  ->constrained('rute')
                  ->onDelete('cascade');
        });
    }
};
