<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TYPE laporan_sampah_status ADD VALUE IF NOT EXISTS 'dibatalkan'");
    }

    public function down(): void
    {
        // Nilai enum PostgreSQL tidak bisa dihapus langsung
    }
};
