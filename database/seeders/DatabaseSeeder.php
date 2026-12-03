<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
       public function run(): void
    {
        $this->call([
            UserSeeder::class,
            TpsSeeder::class,
        ]);

        // Tambahkan Data Armada
        \Illuminate\Support\Facades\DB::table('armada')->insert([
            ['plat_nomor' => 'BG 1234 XY', 'jenis_kendaraan' => 'Truk Dump', 'created_at' => now(), 'updated_at' => now()],
            ['plat_nomor' => 'BG 5678 AB', 'jenis_kendaraan' => 'Arm Roll', 'created_at' => now(), 'updated_at' => now()],
            ['plat_nomor' => 'BG 9012 CD', 'jenis_kendaraan' => 'Truk Dump', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }}