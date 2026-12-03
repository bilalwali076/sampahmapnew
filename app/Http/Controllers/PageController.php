<?php


namespace App\Http\Controllers;

use App\Models\Tps;
use Illuminate\Http\Request;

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
        return view('peta', compact('tps'));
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