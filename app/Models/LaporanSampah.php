<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanSampah extends Model
{
    use HasFactory;

    protected $table = 'laporan_sampah';

    protected $fillable = [
        'user_id',
        'jenis_laporan',
        'deskripsi',
        'alamat',
        'foto',
        'latitude',
        'longitude',
        'status',
        'alasan_penolakan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function penugasan()
    {
        return $this->hasOne(Penugasan::class, 'laporan_id')->latestOfMany();
    }
}