<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kapal', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kapal', 100);
            $table->integer('kapasitas_penumpang');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kapal');
    }
};
