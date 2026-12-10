<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalRutin extends Model
{
    use HasFactory;

    protected $table = 'jadwal_rutin';

    protected $fillable = [
        'tanggal',
        'tps_id',
        'armada_id',
        'supir_id',
        'status',
    ];

    public function tps()
    {
        return $this->belongsTo(Tps::class, 'tps_id');
    }

    public function armada()
    {
        return $this->belongsTo(Armada::class, 'armada_id');
    }

    public function supir()
    {
        return $this->belongsTo(User::class, 'supir_id');
    }

    public function penugasan()
    {
        return $this->hasMany(Penugasan::class, 'jadwal_rutin_id');
    }
}