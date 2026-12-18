<?php

namespace App\Http\Controllers;

use App\Models\Penugasan;
use App\Models\LokasiArmada;
use App\Models\Tps;
use App\Models\JadwalRutin;
use App\Models\Armada;
use App\Services\SupabaseStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupirController extends Controller
{
    // 1A. Halaman Tugas Rutin & Laporan Warga (Digabung dalam 1 Tab)
    public function tugasRutin()
    {
        $user = Auth::user();
        
        // Ambil TPS berdasarkan zona tugas supir (pakai LIKE agar "Ilir Timur" masuk ke "Ilir Timur I/II")
        $tpsRutin = collect(); 
        if ($user->zona_tugas) {
            $tpsRutin = Tps::whereRaw('LOWER(kecamatan) LIKE ?', ['%' . mb_strtolower($user->zona_tugas) . '%'])->get();
        }

        // Cek TPS mana yang sudah diselesaikan hari ini (Ambil tps_id dari relasi jadwalRutin)
        $sudahSelesaiHariIni = Penugasan::where('supir_id', $user->id)
            ->where('status_tugas', 'selesai')
            ->whereNotNull('jadwal_rutin_id') 
            ->where('tanggal_selesai', date('Y-m-d')) 
            ->with('jadwalRutin')
            ->get()
            ->pluck('jadwalRutin.tps_id')
            ->filter()
            ->unique() // Agar ID yang dobel hilang jika tugas diselesaikan berkali-kali
            ->toArray();

        // Ambil data laporan warga juga buat ditampilin di tab kedua
        $tugas = Penugasan::with(['laporan', 'armada'])
                    ->where('supir_id', $user->id)
                    ->where('status_tugas', '!=', 'selesai')
                    ->latest()
                    ->get();

        // Arahkan ke view tugas_saya (yang isinya ada 2 tab)
        return view('supir.tugas_saya', compact('tpsRutin', 'sudahSelesaiHariIni', 'tugas'));
    }

    // 1B. Halaman Tugas Laporan Warga (Kalau diakses lewat URL langsung)
    public function tugasLaporan()
    {
        $user = Auth::user();
        
        $tugas = Penugasan::with(['laporan', 'armada'])
                    ->where('supir_id', $user->id)
                    ->where('status_tugas', '!=', 'selesai')
                    ->latest()
                    ->get();

        // 🔥 JIKA DARI PETA KLIK AKHIRI, LANGSUNG LEMPAR KE FORM UPLOAD FOTO
        if (request()->has('selesai') && $tugas->isNotEmpty()) {
            return redirect()->route('supir.form_selesai_laporan', $tugas->first()->id);
        }

        // Arahkan ke view tugas_saya (tab laporan warga)
        return view('supir.tugas_saya', compact('tugas'));
    }

    // 2. Mulai navigasi laporan warga
    public function mulai(Penugasan $penugasan)
    {
        $penugasan->update(['status_tugas' => 'diproses']);

        return redirect('/peta?lat=' . $penugasan->laporan->latitude . '&lng=' . $penugasan->laporan->longitude);
    }

    // 3. Batalkan tugas laporan warga
    public function batal(Penugasan $penugasan)
    {
        $penugasan->update(['status_tugas' => 'batal']);
        return redirect()->back()->with('success', 'Tugas berhasil dibatalkan.');
    }

    // 4. Selesaikan tugas laporan warga (upload bukti langsung dari daftar tugas)
    public function selesai(Request $request, Penugasan $penugasan)
    {
        $request->validate([
            'foto_bukti' => 'required|image|mimes:jpeg,png,jpg|max:4096'
        ]);

        $fotoPath = SupabaseStorage::upload($request->file('foto_bukti'), 'bukti_angkut');

        $penugasan->update([
            'status_tugas' => 'selesai',
            'foto_bukti'   => $fotoPath
        ]);

        if ($penugasan->laporan) {
            $penugasan->laporan->update(['status' => 'selesai']);
        }

        return back()->with('success', 'Luar biasa! Tugas berhasil diselesaikan.');
    }

    // 4B. Tampilkan Form Upload Foto Laporan Warga (Dari Peta)
    public function formSelesaiLaporan(Penugasan $penugasan)
    {
        return view('supir.selesai_laporan', compact('penugasan'));
    }

    // 4C. Simpan Foto Laporan Warga (Dari Peta)
    public function selesaiLaporan(Request $request, Penugasan $penugasan)
    {
        $request->validate([
            'foto_bukti' => 'required|image|mimes:jpeg,png,jpg|max:4096'
        ]);

        $fotoPath = SupabaseStorage::upload($request->file('foto_bukti'), 'bukti_angkut');

        $penugasan->update([
            'status_tugas' => 'selesai',
            'foto_bukti'   => $fotoPath
        ]);

        if ($penugasan->laporan) {
            $penugasan->laporan->update(['status' => 'selesai']);
        }

        // Bersihkan tujuan di peta (reset)
        LokasiArmada::where('supir_id', Auth::id())->update([
            'nama_tujuan' => null, 'tujuan_lat' => null, 'tujuan_lng' => null
        ]);

        return redirect()->route('supir.tugas_laporan')->with('success', 'Laporan warga berhasil diselesaikan!');
    }

    // 5. Supir klik TPS → simpan tujuan ke lokasi_armada
    public function setTujuan(Request $request)
    {
        $request->validate([
            'tps_id' => 'required|exists:tps,id',
        ]);

        $tps = Tps::findOrFail($request->tps_id);

        $lokasi = LokasiArmada::where('supir_id', Auth::id())
                    ->latest()
                    ->first();

        if (!$lokasi) {
            return response()->json([
                'success' => false,
                'message' => 'Belum ada data lokasi. Kirim GPS dulu.',
            ], 422);
        }

        $lokasi->update([
            'nama_tujuan' => $tps->nama,
            'tujuan_lat'  => $tps->latitude,
            'tujuan_lng'  => $tps->longitude,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tujuan diset: ' . $tps->nama,
            'data'    => $lokasi,
        ]);
    }

    // 6. Supir selesai navigasi → hapus tujuan
    public function akhiri(Request $request)
    {
        $lokasi = LokasiArmada::where('supir_id', Auth::id())
                    ->latest()
                    ->first();

        if ($lokasi) {
            $lokasi->update([
                'nama_tujuan' => null,
                'tujuan_lat'  => null,
                'tujuan_lng'  => null,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Navigasi diakhiri.',
        ]);
    }

    // 7. Tampilkan Form Upload Foto Rutin
    public function formSelesaiRutin(Tps $tps)
    {
        return view('supir.selesai_rutin', compact('tps'));
    }

    // 8. Simpan Foto Tugas Rutin TPS
    public function selesaiRutin(Request $request, Tps $tps)
    {
        $request->validate([
            'foto_bukti' => 'required|image|mimes:jpeg,png,jpg|max:4096'
        ]);

        $fotoPath = SupabaseStorage::upload($request->file('foto_bukti'), 'bukti_rutin');

        $penugasanSebelumnya = Penugasan::where('supir_id', Auth::id())
                                        ->whereNotNull('armada_id')
                                        ->latest()
                                        ->first();
        
        $armadaId = $penugasanSebelumnya ? $penugasanSebelumnya->armada_id : Armada::first()->id;

        // Pakai firstOrCreate untuk mencari/membuat jadwal_rutin berdasarkan tps_id
        $jadwal = JadwalRutin::firstOrCreate(
            ['tps_id' => $tps->id, 'supir_id' => Auth::id()],
            [
                'tanggal'   => date('Y-m-d'),
                'armada_id' => $armadaId,
                'status'    => 'selesai',
            ]
        );

        Penugasan::create([
            'jadwal_rutin_id' => $jadwal->id, // ✅ Pakai ID dari jadwal_rutin, bukan ID TPS
            'supir_id'        => Auth::id(),
            'armada_id'       => $armadaId, 
            'status_tugas'    => 'selesai',
            'tanggal_selesai' => date('Y-m-d'), 
            'foto_bukti'      => $fotoPath,
        ]);

        return redirect()->route('supir.tugas_rutin')->with('success', 'Tugas rutin di ' . $tps->nama . ' berhasil diselesaikan!');
    }

    // 9. Halaman Riwayat Tugas Supir (Dipisah: Riwayat Tugas Warga & Riwayat Tugas Rutin)
    public function riwayatTugas()
    {
        $supirId = Auth::id();

        $riwayatWarga = Penugasan::with(['laporan', 'armada'])
            ->where('supir_id', $supirId)
            ->where('status_tugas', 'selesai')
            ->whereNotNull('laporan_id')
            ->latest()
            ->get();

        $riwayatRutin = Penugasan::with(['jadwalRutin.tps', 'armada'])
            ->where('supir_id', $supirId)
            ->where('status_tugas', 'selesai')
            ->whereNotNull('jadwal_rutin_id')
            ->latest()
            ->get();

        return view('supir.riwayat_tugas', compact('riwayatWarga', 'riwayatRutin'));
    }
}