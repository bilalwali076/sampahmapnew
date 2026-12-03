<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun DLH
        User::create([
            'name' => 'Admin DLH',
            'email' => 'dlh@sampahmap.com',
            'password' => Hash::make('password'),
            'role' => 'dlh',
        ]);

        // Akun Supir
        User::create([
            'name' => 'Budi Supir',
            'email' => 'supir@sampahmap.com',
            'password' => Hash::make('password'),
            'role' => 'supir',
        ]);
        
        // Akun Warga
        User::create([
            'name' => 'Warga Test',
            'email' => 'warga@sampahmap.com',
            'password' => Hash::make('password'),
            'role' => 'masyarakat',
        ]);
    }
}