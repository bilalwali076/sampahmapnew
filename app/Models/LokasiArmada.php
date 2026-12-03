<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiArmada extends Model
{
    protected $table = 'lokasi_armada';

    // 🔥 TAMBAHKAN 3 KOLOM BARU INI
    protected $fillable = [
        'armada_id', 
        'supir_id', 
        'latitude', 
        'longitude',
        'nama_tujuan',
        'tujuan_lat',
        'tujuan_lng'
    ];

    public function armada()
    {
        return $this->belongsTo(Armada::class, 'armada_id');
    }

    public function supir()
    {
        return $this->belongsTo(User::class, 'supir_id');
    }
}