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
        Schema::table('booking', function (Blueprint $table) {
            if (!Schema::hasColumn('booking', 'sudah_digunakan')) {
                $table->boolean('sudah_digunakan')->default(false)->after('qr_code_path');
            }
            if (!Schema::hasColumn('booking', 'digunakan_pada')) {
                $table->timestamp('digunakan_pada')->nullable()->after('sudah_digunakan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking', function (Blueprint $table) {
            $table->dropColumn('sudah_digunakan');
            $table->dropColumn('digunakan_pada');
        });
    }
};
