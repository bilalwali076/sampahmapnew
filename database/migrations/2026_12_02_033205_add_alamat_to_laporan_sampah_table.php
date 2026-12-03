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
        Schema::table('laporan_sampah', function (Blueprint $table) {
            // 🔥 Cek dulu: Jika kolom 'alamat' BELUM ADA, baru tambahkan
            if (!Schema::hasColumn('laporan_sampah', 'alamat')) {
                $table->text('alamat')->nullable()->after('deskripsi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan_sampah', function (Blueprint $table) {
            if (Schema::hasColumn('laporan_sampah', 'alamat')) {
                $table->dropColumn('alamat');
            }
        });
    }
};