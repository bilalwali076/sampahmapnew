<?php

// =========================================================================
// 0. IMPORT CONTROLLER, FACADES, & MODEL
// =========================================================================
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


// =========================================================================
// 1. HALAMAN PUBLIK (Bisa diakses siapa saja tanpa login)
// =========================================================================
Route::get('/', [PageController::class, 'index'])->name('beranda');
Route::get('/peta', [PageController::class, 'peta'])->name('peta');
Route::get('/edukasi', [PageController::class, 'edukasi'])->name('edukasi');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');
Route::get('/panduan', fn () => view('panduan'))->name('panduan');


// =========================================================================
// 2. API PUBLIK / PETA LIVE
// Mengambil titik TPS, statistik laporan, & posisi armada (khusus jika login DLH)
// =========================================================================
Route::get('/api/live-peta', function () {
    $tpsRows = \App\Models\Tps::whereNotNull('latitude')->whereNotNull('longitude')->get();
    $tps = $tpsRows->map(fn ($item) => [
        'id' => $item->id,
        'name' => $item->nama,
        'type' => strtolower((string) $item->tipe),
        'kecamatan' => $item->kecamatan ?? '',
        'description' => $item->alamat,
        'position' => [(float) $item->latitude, (float) $item->longitude],
    ])->values();

    $isDlh = Auth::check() && Auth::user()->role === 'dlh';

$armada = $isDlh
    ? LokasiArmada::with(['armada', 'supir'])
        ->whereHas('supir', fn ($q) => $q->where('is_online', true))
        ->orderByDesc('updated_at')
        ->orderByDesc('id')
        ->get()
        ->unique('supir_id')
        ->values()
        ->map(fn ($l) => [
            'supir_id' => $l->supir_id,
            'armada_id' => $l->armada_id,
            'plat_nomor' => $l->armada?->plat_nomor ?? '-',
            'supir' => $l->supir?->name ?? '-',
            'latitude' => (float) $l->latitude,
            'longitude' => (float) $l->longitude,
        ])
    : collect();

    return response()->json([
        'success' => true,
        'tps' => $tps,
        'armada' => $armada,
        'stats' => [
            'lokasi' => $tps->count(),
            'laporan_aktif' => \App\Models\LaporanSampah::whereIn('status', ['pending', 'diproses'])->count(),
            'kontributor' => \App\Models\LaporanSampah::distinct('user_id')->count('user_id'),
        ],
    ]);
})->name('api.live_peta');


// =========================================================================
// 3. AREA WAJIB LOGIN (Semua Role: Warga, DLH, Supir)
// =========================================================================
Route::middleware('auth')->group(function () {

    // ---------------------------------------------------------------------
    // 3A. UMUM: Dashboard Utama & Pengaturan Profil Akun
    // ---------------------------------------------------------------------
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ---------------------------------------------------------------------
    // 3B. ROLE WARGA: Pelaporan Sampah & Riwayat Laporan
    // ---------------------------------------------------------------------
    // Lapor (Warga)
    Route::get('/lapor', [LaporanController::class, 'create'])->name('lapor');
    Route::post('/lapor', [LaporanController::class, 'store'])->name('lapor.store');
    Route::get('/riwayat', [LaporanController::class, 'riwayat'])->name('riwayat');

    // ---------------------------------------------------------------------
    // 3C. ROLE DLH (ADMIN): Manajemen Laporan, Armada, User, TPS, & Zona
    // Prefix URL: /dlh/...
    // ---------------------------------------------------------------------
    // ==========================================
    // DLH
    // ==========================================
    Route::middleware('role:dlh')->prefix('dlh')->group(function () {
        // Ringkasan & Pengelolaan Laporan Warga (Tugaskan Supir / Tolak)
        Route::get('/dashboard', [DlhController::class, 'dashboard'])->name('dlh.dashboard');
        Route::get('/laporan', [DlhController::class, 'laporanIndex'])->name('dlh.laporan');
        Route::post('/laporan/{laporan}/assign', [DlhController::class, 'assign'])->name('dlh.assign');
        Route::post('/laporan/{laporan}/batal', [DlhController::class, 'batal'])->name('dlh.batal');

        // Peta Monitoring Live Armada
        Route::get('/monitoring', fn() => view('dlh.monitoring'))->name('dlh.monitoring');
        
        // Riwayat Rutin
        Route::get('/riwayat-rutin', [DlhController::class, 'riwayatRutin'])->name('dlh.riwayat_rutin');
        
        // 🔥 Manajemen User (Lihat, Tambah, Ubah Role)
        Route::get('/users', [UserManagementController::class, 'index'])->name('dlh.users.index');
        Route::post('/users', [UserManagementController::class, 'store'])->name('dlh.users.store');
        Route::post('/users/{user}/role', [UserManagementController::class, 'updateRole'])->name('dlh.users.update_role');
        
        // 🔥 Manajemen TPS (Tambah & Hapus)
        Route::get('/tps', [TpsController::class, 'index'])->name('dlh.tps.index');
        Route::post('/tps/store-batch', [TpsController::class, 'storeBatch'])->name('dlh.tps.store_batch');
        Route::delete('/tps/{tps}', [TpsController::class, 'destroy'])->name('dlh.tps.destroy'); // 🔥 RUTE HAPUS TPS
        
        // Kelola Zona (Atur wilayah kerja supir)
        Route::get('/kelola-zona', [DlhController::class, 'kelolaZona'])->name('dlh.kelola_zona');
       Route::post('/kelola-zona/{id}', [DlhController::class, 'updateZona'])->name('dlh.update_zona');
        
    });

    // ---------------------------------------------------------------------
    // 3D. API KHUSUS DLH: Data Real-Time Monitoring Peta
    // Mengambil posisi supir online, tujuan aktif, laporan pending, & semua TPS
    // ---------------------------------------------------------------------
    // API JSON: Data Armada untuk Peta DLH
    Route::middleware('role:dlh')->get('/api/monitoring', function () {
        $lokasi = LokasiArmada::with(['armada', 'supir'])
            ->whereHas('supir', function($q) { $q->where('is_online', true); })
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get()
            ->unique('supir_id')
            ->values();
        // Ambil tugas aktif semua supir sekaligus (prioritaskan yang sedang 'diproses')
        $tugasAktif = Penugasan::with('laporan')
            ->whereIn('supir_id', $lokasi->pluck('supir_id')->unique())
            ->whereIn('status_tugas', ['pending', 'diproses'])
            ->orderByRaw("CASE WHEN status_tugas = 'diproses' THEN 0 ELSE 1 END")
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get()
            ->unique('supir_id')
            ->keyBy('supir_id');
        $rows = $lokasi
            ->map(function ($l) use ($tugasAktif) {
                $tugas = $tugasAktif->get($l->supir_id);
                $laporan = $tugas ? $tugas->laporan : null;
                $sedangDiprosesLaporan = $tugas && $tugas->status_tugas === 'diproses' && $laporan;
                $punyaTujuanRutin = $l->tujuan_lat !== null && $l->tujuan_lng !== null;

                if ($sedangDiprosesLaporan) {
                    $tujuanAlamat = $laporan->alamat ?? 'Laporan Warga';
                    $tujuanLat = (float) $laporan->latitude;
                    $tujuanLng = (float) $laporan->longitude;
                } elseif ($punyaTujuanRutin) {
                    $tujuanAlamat = $l->nama_tujuan ?? 'TPS Tujuan';
                    $tujuanLat = (float) $l->tujuan_lat;
                    $tujuanLng = (float) $l->tujuan_lng;
                } elseif ($laporan) {
                    $tujuanAlamat = $laporan->alamat ?? 'Laporan Warga';
                    $tujuanLat = (float) $laporan->latitude;
                    $tujuanLng = (float) $laporan->longitude;
                } else {
                    $tujuanAlamat = 'Standby (Tidak ada tugas)';
                    $tujuanLat = null;
                    $tujuanLng = null;
                }

                return [
                    'supir_id'      => $l->supir_id,
                    'armada_id'     => $l->armada_id,
                    'plat_nomor'    => $l->armada?->plat_nomor ?? '-',
                    'supir'         => $l->supir?->name ?? '-',
                    'latitude'      => (float) $l->latitude,
                    'longitude'     => (float) $l->longitude,
                    'updated_at'    => $l->updated_at?->toIso8601String(),
                    'fresh'         => $l->updated_at && $l->updated_at->gt(now()->subMinutes(5)),
                    'status_tugas'  => $tugas?->status_tugas ?? ($punyaTujuanRutin ? 'diproses' : 'tidak_ada'),
                    'tujuan_alamat' => $tujuanAlamat,
                    'tujuan_lat'    => $tujuanLat,
                    'tujuan_lng'    => $tujuanLng,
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

    // ---------------------------------------------------------------------
    // 3E. ROLE SUPIR: Eksekusi Tugas Rutin TPS & Tugas Laporan Warga
    // Prefix URL: /supir/... | Prefix Nama: supir....
    // ---------------------------------------------------------------------
    Route::middleware('role:supir')->prefix('supir')->name('supir.')->group(function () {
        // Daftar Tugas (Dashboard, Rutin TPS, Laporan Warga)
        Route::get('/dashboard', [SupirController::class, 'tugasRutin'])->name('dashboard');
        Route::get('/tugas-rutin', [SupirController::class, 'tugasRutin'])->name('tugas_rutin');
        Route::get('/tugas-laporan', [SupirController::class, 'tugasLaporan'])->name('tugas_laporan');
        Route::get('/riwayat-tugas', [SupirController::class, 'riwayatTugas'])->name('riwayat_tugas');
        
        // Aksi Cepat Status Penugasan (Mulai, Selesai, Batal)
        Route::post('/tugas/{penugasan}/selesai', [SupirController::class, 'selesai'])->name('selesai');
        Route::post('/tugas/{penugasan}/mulai', [SupirController::class, 'mulai'])->name('mulai');
        Route::post('/tugas/{penugasan}/batal', [SupirController::class, 'batal'])->name('batal');
        
        // Penyelesaian Tugas Rutin TPS (Form & Upload Bukti)
        Route::get('/tugas-rutin/{tps}/selesai', [SupirController::class, 'formSelesaiRutin'])->name('form_rutin');
        Route::post('/tugas-rutin/{tps}/selesai', [SupirController::class, 'selesaiRutin'])->name('selesai_rutin');

        // Penyelesaian Tugas Laporan Warga (Dari Peta / Form Bukti)
        Route::post('/peta/selesai-navigasi/{penugasan}', [SupirController::class, 'selesaiDariPeta'])->name('supir.selesai_dari_peta');
                Route::get('/laporan/{penugasan}/selesai', [SupirController::class, 'formSelesaiLaporan'])->name('form_selesai_laporan');
        Route::post('/laporan/{penugasan}/selesai', [SupirController::class, 'selesaiLaporan'])->name('selesai_laporan');
        
    });

    // ---------------------------------------------------------------------
    // 3F. API KHUSUS SUPIR: GPS Tracking, Navigasi, & Status Online
    // Dipanggil oleh JavaScript di halaman Supir secara background (AJAX/Fetch)
    // ---------------------------------------------------------------------
    // API Supir (Tracking, dll)
    // 1) Update koordinat GPS supir secara berkala
    Route::middleware('role:supir')->post('/api/tracking', function (Request $request) {
        try {
            $supir_id = Auth::id();
            $lokasi = LokasiArmada::where('supir_id', $supir_id)->orderByDesc('updated_at')->orderByDesc('id')->first();
            $armada_id = $request->armada_id ?? $lokasi?->armada_id ?? Armada::first()?->id;
            if (!$armada_id) return response()->json(['status' => 'error', 'message' => 'Tidak ada armada'], 422);
            if ($lokasi) {
                $lokasi->update(['armada_id' => $armada_id, 'latitude' => $request->latitude, 'longitude' => $request->longitude]);
            } else {
                LokasiArmada::create(['supir_id' => $supir_id, 'armada_id' => $armada_id, 'latitude' => $request->latitude, 'longitude' => $request->longitude]);
            }
            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    })->name('api.tracking');

    // 2) Set titik tujuan navigasi TPS rutin yang sedang dituju supir
    Route::middleware('role:supir')->post('/api/supir/set-tujuan', function (Request $request) {
        $updated = LokasiArmada::where('supir_id', Auth::id())->update([
            'nama_tujuan' => $request->nama_tujuan,
            'tujuan_lat' => $request->tujuan_lat,
            'tujuan_lng' => $request->tujuan_lng,
        ]);
        return response()->json(['success' => $updated > 0]);
    })->name('api.set_tujuan');

    // 3) Akhiri navigasi & reset tujuan (batalkan penugasan yang sedang diproses)
    Route::middleware('role:supir')->post('/api/supir/akhiri-navigasi', function () {
        $penugasan = Penugasan::where('supir_id', Auth::id())->where('status_tugas', 'diproses')->first();
        if ($penugasan) $penugasan->update(['status_tugas' => 'batal']);
        LokasiArmada::where('supir_id', Auth::id())->update(['nama_tujuan' => null, 'tujuan_lat' => null, 'tujuan_lng' => null]);
        return response()->json(['success' => true]);
    })->name('api.akhiri');

    // 4) Switch status supir Online / Offline (agar tampil/hilang di peta DLH)
    Route::middleware('role:supir')->post('/api/supir/toggle-online', function () {
        $user = Auth::user();
        $user->is_online = !$user->is_online;
        $user->save();
        return response()->json(['is_online' => $user->is_online]);
    })->name('api.toggle_online');
});


// =========================================================================
// 4. AUTENTIKASI (Login, Register, Logout, Lupa Password dari Breeze/Auth)
// =========================================================================
require __DIR__.'/auth.php';