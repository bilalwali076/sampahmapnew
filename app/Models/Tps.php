<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tps extends Model
{
    use HasFactory;

    // Pastikan Laravel membaca tabel 'tps' (bukan 'tpses')
    protected $table = 'tps'; 

       protected $fillable = [
        'nama', 
        'tipe', 
        'alamat', 
        'kecamatan',
        'latitude',   // 🔥 Tambahkan ini
        'longitude'   // 🔥 Tambahkan ini
    ];
}