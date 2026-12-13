<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DlhController;
use App\Http\Controllers\SupirController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\TpsController; // 🔥 Tambahan Import TpsController
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Penugasan;
use App\Models\LokasiArmada;
use App\Models\Armada;

// ==========================================
// RUTE PUBLIK
// ==========================================
Route::get('/', [PageController::class, 'index'])->name('beranda');
Route::get('/peta', [PageController::class, 'peta'])->name('peta');
Route::get('/edukasi', [PageController::class, 'edukasi'])->name('edukasi');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');

// ==========================================
// RUTE SETELAH LOGIN
// ==========================================
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Lapor (Warga)
    Route::get('/lapor', [LaporanController::class, 'create'])->name('lapor');
    Route::post('/lapor', [LaporanController::class, 'store'])->name('lapor.store');
    Route::get('/riwayat', [LaporanController::class, 'riwayat'])->name('riwayat');

    // ==========================================
    // DLH
    // ==========================================
    Route::middleware('role:dlh')->prefix('dlh')->group(function () {
        Route::get('/dashboard', [DlhController::class, 'dashboard'])->name('dlh.dashboard');
        Route::get('/laporan', [DlhController::class, 'laporanIndex'])->name('dlh.laporan');
        Route::post('/laporan/{laporan}/assign', [DlhController::class, 'assign'])->name('dlh.assign');
        Route::get('/monitoring', fn() => view('dlh.monitoring'))->name('dlh.monitoring');
        
        // Riwayat Rutin
        Route::get('/riwayat-rutin', [DlhController::class, 'riwayatRutin'])->name('dlh.riwayat_rutin');
        
        // 🔥 Manajemen User
        Route::get('/users', [UserManagementController::class, 'index'])->name('dlh.users.index');
        Route::post('/users', [UserManagementController::class, 'store'])->name('dlh.users.store');
        Route::post('/users/{user}/role', [UserManagementController::class, 'updateRole'])->name('dlh.users.update_role');
        
        // 🔥 Manajemen TPS (Tambah & Hapus)
        Route::get('/tps', [TpsController::class, 'index'])->name('dlh.tps.index');
        Route::post('/tps/store-batch', [TpsController::class, 'storeBatch'])->name('dlh.tps.store_batch');
        Route::delete('/tps/{tps}', [TpsController::class, 'destroy'])->name('dlh.tps.destroy'); // 🔥 RUTE HAPUS TPS
        
        // Kelola Zona
        Route::get('/kelola-zona', [DlhController::class, 'kelolaZona'])->name('dlh.kelola_zona');
       Route::post('/kelola-zona/{id}', [DlhController::class, 'updateZona'])->name('dlh.update_zona');
        
    });

    // API JSON: Data Armada untuk Peta DLH
    Route::middleware('role:dlh')->get('/api/monitoring', function () {
        $ids = LokasiArmada::selectRaw('MAX(id) as id')->groupBy('supir_id')->pluck('id');
        $lokasi = LokasiArmada::with(['armada', 'supir'])
            ->whereIn('id', $ids)
            ->whereHas('supir', function($q) { $q->where('is_online', true); })
            ->get();
        // Ambil tugas aktif semua supir sekaligus (hindari query per truk)
        $tugasAktif = Penugasan::with('laporan')
            ->whereIn('supir_id', $lokasi->pluck('supir_id')->unique())
            ->whereIn('status_tugas', ['pending', 'diproses'])
            ->orderBy('id')
            ->get()
            ->unique('supir_id')
            ->keyBy('supir_id');
        $rows = $lokasi
            ->map(function ($l) use ($tugasAktif) {
                $tugas = $tugasAktif->get($l->supir_id);
                $laporan = $tugas ? $tugas->laporan : null;
                return [
                    'supir_id'      => $l->supir_id,
                    'armada_id'     => $l->armada_id,
                    'plat_nomor'    => $l->armada?->plat_nomor ?? '-',
                    'supir'         => $l->supir?->name ?? '-',
                    'latitude'      => (float) $l->latitude,
                    'longitude'     => (float) $l->longitude,
                    'updated_at'    => $l->updated_at?->toIso8601String(),
                    'fresh'         => $l->updated_at && $l->updated_at->gt(now()->subMinutes(5)),
                    'status_tugas'  => $tugas?->status_tugas ?? 'tidak_ada',
                    'tujuan_alamat' => $laporan?->alamat ?? $l?->nama_tujuan ?? 'Standby (Tidak ada tugas)',
                    'tujuan_lat'    => $laporan?->latitude ?? $l?->tujuan_lat,
                    'tujuan_lng'    => $laporan?->longitude ?? $l?->tujuan_lng,
                ];
            });

        return response()->json([
            'success' => true,
            'count'   => $rows->count(),
            'data'    => $rows->values(),
            'laporan_warga' => \App\Models\LaporanSampah::whereIn('status', ['pending', 'diproses'])->whereNotNull('latitude')->whereNotNull('longitude')->get(['id', 'jenis_laporan', 'alamat', 'latitude', 'longitude'])->values(),
            'semua_tps'     => \App\Models\Tps::whereNotNull('latitude')->whereNotNull('longitude')->get()->map(fn($t) => ['id' => $t->id, 'nama' => $t->nama, 'latitude' => (float)$t->latitude, 'longitude' => (float)$t->longitude])->values()
        ]);
    })->name('api.monitoring');

    // ==========================================
    // SUPIR
    // ==========================================
    Route::middleware('role:supir')->prefix('supir')->name('supir.')->group(function () {
        Route::get('/dashboard', [SupirController::class, 'tugasRutin'])->name('dashboard');
        Route::get('/tugas-rutin', [SupirController::class, 'tugasRutin'])->name('tugas_rutin');
        Route::get('/tugas-laporan', [SupirController::class, 'tugasLaporan'])->name('tugas_laporan');
        
        Route::post('/tugas/{penugasan}/selesai', [SupirController::class, 'selesai'])->name('selesai');
        Route::post('/tugas/{penugasan}/mulai', [SupirController::class, 'mulai'])->name('mulai');
        Route::post('/tugas/{penugasan}/batal', [SupirController::class, 'batal'])->name('batal');
        
        Route::get('/tugas-rutin/{tps}/selesai', [SupirController::class, 'formSelesaiRutin'])->name('form_rutin');
        Route::post('/tugas-rutin/{tps}/selesai', [SupirController::class, 'selesaiRutin'])->name('selesai_rutin');
        Route::post('/peta/selesai-navigasi/{penugasan}', [SupirController::class, 'selesaiDariPeta'])->name('supir.selesai_dari_peta');
                Route::get('/laporan/{penugasan}/selesai', [SupirController::class, 'formSelesaiLaporan'])->name('form_selesai_laporan');
        Route::post('/laporan/{penugasan}/selesai', [SupirController::class, 'selesaiLaporan'])->name('selesai_laporan');
        
    });

    // API Supir (Tracking, dll)
    Route::middleware('role:supir')->post('/api/tracking', function (Request $request) {
        try {
            $supir_id = Auth::id();
            $armada_id = $request->armada_id ?? Armada::first()?->id;
            if (!$armada_id) return response()->json(['status' => 'error', 'message' => 'Tidak ada armada'], 422);
            LokasiArmada::updateOrCreate(['supir_id' => $supir_id], ['armada_id' => $armada_id, 'latitude' => $request->latitude, 'longitude' => $request->longitude]);
            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    })->name('api.tracking');

    Route::middleware('role:supir')->post('/api/supir/set-tujuan', function (Request $request) {
        $lokasi = LokasiArmada::where('supir_id', Auth::id())->first();
        if ($lokasi) {
            $lokasi->update(['nama_tujuan' => $request->nama_tujuan, 'tujuan_lat' => $request->tujuan_lat, 'tujuan_lng' => $request->tujuan_lng]);
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    })->name('api.set_tujuan');

    Route::middleware('role:supir')->post('/api/supir/akhiri-navigasi', function () {
        $penugasan = Penugasan::where('supir_id', Auth::id())->where('status_tugas', 'diproses')->first();
        if ($penugasan) $penugasan->update(['status_tugas' => 'batal']);
        LokasiArmada::where('supir_id', Auth::id())->update(['nama_tujuan' => null, 'tujuan_lat' => null, 'tujuan_lng' => null]);
        return response()->json(['success' => true]);
    })->name('api.akhiri');

    Route::middleware('role:supir')->post('/api/supir/toggle-online', function () {
        $user = Auth::user();
        $user->is_online = !$user->is_online;
        $user->save();
        return response()->json(['is_online' => $user->is_online]);
    })->name('api.toggle_online');
});

require __DIR__.'/auth.php';