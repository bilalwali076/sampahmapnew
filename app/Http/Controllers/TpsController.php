<?php

namespace App\Http\Controllers;

use App\Models\Tps;
use Illuminate\Http\Request;

class TpsController extends Controller
{
    public function index()
    {
        $tps = Tps::latest()->get();
        return view('dlh.tps.index', compact('tps'));
    }

    public function storeBatch(Request $request)
    {
        $request->validate([
            'tps' => 'required|array',
            'tps.*.nama' => 'required|string|max:255',
            'tps.*.alamat' => 'required|string', // 🔥 Tambah validasi alamat
            'tps.*.kecamatan' => 'required|string',
            'tps.*.latitude' => 'required|numeric',
            'tps.*.longitude' => 'required|numeric',
        ]);

        foreach ($request->tps as $data) {
            Tps::create([
                'nama' => $data['nama'],
                'alamat' => $data['alamat'], // 🔥 Masukkan alamat
                'kecamatan' => $data['kecamatan'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'tipe' => 'TPS',
            ]);
        }

        return back()->with('success', 'Semua TPS berhasil ditambahkan!');
    }

    // 🔥 FUNGSI BARU: Hapus TPS
    public function destroy(Tps $tps)
    {
        $tps->delete();
        return back()->with('success', 'TPS berhasil dihapus!');
    }
}