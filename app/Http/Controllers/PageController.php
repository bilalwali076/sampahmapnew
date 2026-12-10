<?php

namespace App\Http\Controllers;

use App\Models\Tps;
use App\Models\Penugasan; // 🔥 Tambahan Import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // 🔥 Tambahan Import

class PageController extends Controller
{
    // Fungsi bantuan untuk menyesuaikan data DB ke format JS native Anda
    private function getTpsData()
    {
        return Tps::all()->map(function ($item) {
            return [
                'name' => $item->nama,
                'type' => $item->tipe,
                'description' => $item->alamat,
                'position' => [(float)$item->latitude, (float)$item->longitude]
            ];
        });
    }

    public function index()
    {
        $tps = $this->getTpsData();
        return view('beranda', compact('tps'));
    }

    public function peta()
    {
        $tps = $this->getTpsData();

        // 🔥 TAMBAHAN: Cari tahu apakah supir ini sedang mengerjakan tugas
        $penugasan_aktif = null;
        if (Auth::check() && Auth::user()->role === 'supir') {
            $penugasan_aktif = Penugasan::where('supir_id', Auth::id())
                                ->where('status_tugas', 'diproses')
                                ->first();
        }

        // Kirim $penugasan_aktif ke view peta
        return view('peta', compact('tps', 'penugasan_aktif'));
    }

    public function edukasi()
    {
        return view('edukasi');
    }

    public function tentang()
    {
        $tps = $this->getTpsData();
        return view('tentang', compact('tps'));
    }
}