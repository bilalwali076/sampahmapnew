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
    Schema::create('penugasan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('laporan_id')->nullable()->constrained('laporan_sampah')->onDelete('cascade');
        $table->foreignId('jadwal_rutin_id')->nullable()->constrained('jadwal_rutin')->onDelete('cascade');
        $table->foreignId('armada_id')->constrained('armada')->onDelete('cascade');
        $table->foreignId('supir_id')->constrained('users')->onDelete('cascade');
        $table->enum('status_tugas', ['pending', 'diproses', 'selesai'])->default('pending');
        $table->string('foto_bukti')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penugasan');
    }
};