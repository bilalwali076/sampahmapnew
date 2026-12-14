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
                'id' => $item->id,
                'name' => $item->nama,
                'type' => strtolower((string) $item->tipe),
                'kecamatan' => $item->kecamatan ?? '',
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

        // 🔥 TAMBAHAN: Cari tahu apakah supir ini sedang mengerjakan tugas + daftar TPS rutin & laporan warga miliknya
        $penugasan_aktif = null;
        $supirTpsIds = [];
        $supirLaporan = [];
        if (Auth::check() && Auth::user()->role === 'supir') {
            $user = Auth::user();
            $penugasan_aktif = Penugasan::where('supir_id', $user->id)
                                ->where('status_tugas', 'diproses')
                                ->first();

            if ($user->zona_tugas) {
                $supirTpsIds = Tps::whereRaw('LOWER(kecamatan) LIKE ?', ['%' . mb_strtolower($user->zona_tugas) . '%'])
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->values()
                    ->all();
            }

            $supirLaporan = Penugasan::with('laporan')
                ->where('supir_id', $user->id)
                ->whereIn('status_tugas', ['pending', 'diproses'])
                ->get()
                ->filter(fn ($p) => $p->laporan && $p->laporan->latitude && $p->laporan->longitude)
                ->map(fn ($p) => [
                    'id' => $p->laporan->id,
                    'penugasan_id' => $p->id,
                    'name' => 'Laporan: ' . ($p->laporan->jenis_laporan ?? 'Sampah Warga'),
                    'type' => 'laporan',
                    'isLaporan' => true,
                    'description' => $p->laporan->alamat ?? 'Lokasi laporan warga',
                    'position' => [(float) $p->laporan->latitude, (float) $p->laporan->longitude],
                ])
                ->values()
                ->all();
        }

        $kecamatanList = Tps::whereNotNull('kecamatan')
            ->where('kecamatan', '!=', '')
            ->distinct()
            ->orderBy('kecamatan')
            ->pluck('kecamatan')
            ->values();

        // Kirim data ke view peta
        return view('peta', compact('tps', 'penugasan_aktif', 'supirTpsIds', 'supirLaporan', 'kecamatanList'));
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