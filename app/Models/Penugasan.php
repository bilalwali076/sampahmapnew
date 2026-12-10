<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penugasan extends Model
{
    use HasFactory;

    protected $table = 'penugasan';

    protected $fillable = [
        'laporan_id',
        'jadwal_rutin_id',
        'armada_id',
        'supir_id',
        'status_tugas',
        'tanggal_selesai',
        'foto_bukti',
    ];

    public function laporan()
    {
        return $this->belongsTo(LaporanSampah::class, 'laporan_id');
    }

    public function armada()
    {
        return $this->belongsTo(Armada::class, 'armada_id');
    }

    public function supir()
    {
        return $this->belongsTo(User::class, 'supir_id');
    }

    // 🔥 tambahan baru
    public function jadwalRutin()
    {
        return $this->belongsTo(JadwalRutin::class, 'jadwal_rutin_id');
    }
}