<?php

namespace App\Http\Controllers;

use App\Models\LaporanSampah;
use App\Models\Penugasan;
use App\Models\User;
use App\Models\Armada;
use App\Models\Tps;
use Illuminate\Http\Request;

class DlhController extends Controller
{
    // 1. Dashboard Utama DLH (TETAP)
    public function dashboard()
    {
        $totalLaporan = LaporanSampah::count();
        $laporanPending = LaporanSampah::where('status', 'pending')->count();
        $laporanSelesai = LaporanSampah::where('status', 'selesai')->count();
        
        return view('dlh.dashboard', compact('totalLaporan', 'laporanPending', 'laporanSelesai'));
    }

    // 2. Halaman Verifikasi Laporan (UBAH QUERY)
    public function laporanIndex()
    {
        // 🔥 TAMBAHAN: Hanya ambil laporan warga, sembunyikan 'Rutin TPS'
        $laporan = LaporanSampah::with('user')
                    ->where('jenis_laporan', '!=', 'Rutin TPS') 
                    ->latest()
                    ->get();
                    
        $supir = User::where('role', 'supir')->get();
        $armada = Armada::all();

        return view('dlh.laporan', compact('laporan', 'supir', 'armada'));
    }

    // 3. Proses Assign Tugas ke Supir (TETAP)
    public function assign(Request $request, LaporanSampah $laporan)
    {
        $request->validate([
            'supir_id' => 'required|exists:users,id',
            'armada_id' => 'required|exists:armada,id',
        ]);

        // 1. Ubah status laporan menjadi 'diproses'
        $laporan->update(['status' => 'diproses']);

        // 2. Catat ke tabel penugasan
        Penugasan::create([
            'laporan_id' => $laporan->id,
            'supir_id' => $request->supir_id,
            'armada_id' => $request->armada_id,
            'status_tugas' => 'pending'
        ]);

        return back()->with('success', 'Tugas berhasil di-assign ke Supir!');
    }

    // 1. Tampilkan halaman Kelola Zona
    public function kelolaZona()
    {
        // Ambil semua supir
        $supirs = User::where('role', 'supir')->get();
        
        // 🔥 UBAHAN: Ambil daftar kecamatan otomatis dari database TPS
        $kecamatanList = Tps::select('kecamatan')
                            ->whereNotNull('kecamatan')
                            ->distinct()
                            ->orderBy('kecamatan', 'asc')
                            ->pluck('kecamatan');

        return view('dlh.kelola_zona', compact('supirs', 'kecamatanList'));
    }

    // 2. Simpan perubahan zona (TETAP)
    public function updateZona(Request $request, $id)
    {
        $request->validate([
            'zona_tugas' => 'required|string'
        ]);

        $supir = User::findOrFail($id);
        $supir->update([
            'zona_tugas' => $request->zona_tugas
        ]);

        return back()->with('success', 'Zona tugas ' . $supir->name . ' berhasil diperbarui.');
    }

    // 3. Riwayat Rutin DLH
    public function riwayatRutin()
    {
        // 🔥 UBAHAN: Ambil dari tabel Penugasan yang udah diselesaikan supir
        $riwayat = Penugasan::with(['supir'])
            ->whereNotNull('tanggal_selesai')
            ->whereNotNull('foto_bukti')
            ->latest()
            ->paginate(12); 

        return view('dlh.riwayat_rutin', compact('riwayat'));
    }

    // 4. Batalkan Laporan (wajib alasan)
    public function batal(Request $request, LaporanSampah $laporan)
    {
        $request->validate([
            'alasan' => 'required|string|min:3|max:1000',
        ], [
            'alasan.required' => 'Alasan pembatalan wajib diisi.',
            'alasan.min' => 'Alasan terlalu singkat (minimal 3 karakter).',
        ]);

        if (in_array($laporan->status, ['selesai', 'dibatalkan'])) {
            return back()->with('error', 'Laporan yang sudah selesai atau dibatalkan tidak dapat dibatalkan lagi.');
        }

        $laporan->update([
            'status' => 'dibatalkan',
            'alasan_penolakan' => $request->alasan,
        ]);

        Penugasan::where('laporan_id', $laporan->id)
            ->whereIn('status_tugas', ['pending', 'diproses'])
            ->update(['status_tugas' => 'batal']);

        return back()->with('success', 'Laporan berhasil dibatalkan.');
    }
}