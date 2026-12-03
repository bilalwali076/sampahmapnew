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
    Schema::create('jadwal_rutin', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        $table->foreignId('tps_id')->constrained('tps')->onDelete('cascade');
        $table->foreignId('armada_id')->constrained('armada')->onDelete('cascade');
        $table->foreignId('supir_id')->constrained('users')->onDelete('cascade');
        $table->enum('status', ['belum_mulai', 'selesai'])->default('belum_mulai');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_rutin');
    }
};