<?php

namespace App\Http\Controllers;

use App\Models\LaporanSampah;
use App\Models\Tps; // 🔥 Tambahkan ini
use App\Services\SupabaseStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    // 1. Tampilkan Form Lapor
    public function create()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        // 🔥 Ambil data TPS dari database
        $tps = Tps::all(); 
        
        return view('lapor', compact('tps')); // 🔥 Kirim ke view
    }

    // 2. Simpan Laporan ke Database
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Sesi Anda telah habis.');
        }

        $request->validate([
            'jenis_laporan' => 'required|string',
            'alamat' => 'required|string',
            'deskripsi' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'tps_id' => 'nullable|exists:tps,id', // 🔥 Validasi opsional untuk tps_id
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:4096'
        ]);
                $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = SupabaseStorage::upload($request->file('foto'), 'laporan');
        }
        
        LaporanSampah::create([
            'user_id'       => Auth::id(),
            'jenis_laporan' => $request->jenis_laporan,
            'deskripsi'     => $request->deskripsi,
            'alamat'        => $request->alamat,
            'latitude'      => $request->latitude,
            'longitude'     => $request->longitude,
            'tps_id'        => $request->tps_id, 
            'foto'          => $fotoPath, // 🔥 INI YANG PALING PENTING
            'status'        => 'pending',
        ]);

       

        return redirect()->route('riwayat')->with('success', 'Laporan berhasil dikirim!');
    }

    // 3. FUNGSI RIWAYAT
    public function riwayat()
    {
        $riwayat = LaporanSampah::where('user_id', Auth::id())
                    ->latest()
                    ->get();
                    
        return view('riwayat', compact('riwayat'));
    }
}