<?php


namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TpsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'TPS Pulau Layang', 'tipe' => 'tps', 'alamat' => 'Plaju, Kota Palembang', 'latitude' => -3.010974, 'longitude' => 104.820777],
            ['nama' => 'TPS Ki Rangga Wirasantika', 'tipe' => 'tps', 'alamat' => 'Jl. Kironggo Wirosentiko', 'latitude' => -2.998725, 'longitude' => 104.750345],
            ['nama' => 'TPS Panca Usaha', 'tipe' => 'tps', 'alamat' => 'Jl. Panca Usaha, 5 Ulu', 'latitude' => -3.005958, 'longitude' => 104.762775],
            ['nama' => 'TPS Lemabang', 'tipe' => 'tps', 'alamat' => 'Jl. Bambang Utoyo, 3 Ilir', 'latitude' => -2.971613, 'longitude' => 104.78308],
            ['nama' => 'TPS Jl. Diponegoro', 'tipe' => 'tps', 'alamat' => 'Jl. Diponegoro, Talang Semut', 'latitude' => -2.9945814, 'longitude' => 104.7486345],
            ['nama' => 'TPS Pancasila', 'tipe' => 'tps', 'alamat' => 'Jl. Pangeran Sido Ing Kenayan', 'latitude' => -3.019116, 'longitude' => 104.732024],
            ['nama' => 'TPS Lorong Kapitan', 'tipe' => 'tps', 'alamat' => 'Lr. Kapitan, Seberang Ulu I', 'latitude' => -3.012857, 'longitude' => 104.752005],
            ['nama' => 'TPS Sultan Syahrir', 'tipe' => 'tps', 'alamat' => 'Jl. Sutan Syahrir, Ilir Timur II', 'latitude' => -2.96454, 'longitude' => 104.77843],
        ];
        DB::table('tps')->insert($data);
    }
}