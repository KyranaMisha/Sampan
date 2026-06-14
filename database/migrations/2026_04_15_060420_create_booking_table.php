<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking', 20)->unique();
            $table->string('nama_penumpang', 100);
            $table->string('no_hp', 20);
            $table->integer('jumlah_tiket');
            $table->decimal('total_harga', 12, 2);
            $table->foreignId('jadwal_id')->constrained('jadwal')->onDelete('cascade');
            $table->date('tanggal_booking');
            $table->enum('status_pembayaran', ['belum_bayar', 'sudah_bayar', 'dibatalkan'])
                  ->default('belum_bayar');
            $table->string('qr_code_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
