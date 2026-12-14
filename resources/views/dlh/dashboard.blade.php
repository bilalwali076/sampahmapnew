@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 16px 14px 100px; max-width: 760px; margin: 0 auto;">

    <!-- Slim Header -->
    <div style="background: linear-gradient(135deg, #064E3B 0%, #059669 100%); color: #fff; border-radius: 16px; padding: 16px 18px; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 6px 18px rgba(5,150,105,0.2);">
        <div>
            <div style="font-size: 0.7rem; opacity: 0.85; text-transform: uppercase; letter-spacing: 0.6px; font-weight: 700;">Dinas Lingkungan Hidup</div>
            <h1 style="font-size: 1.15rem; font-weight: 800; margin: 2px 0 0; color: #fff;">Dashboard Monitoring</h1>
        </div>
        <a href="{{ route('dlh.monitoring') }}" style="background: rgba(255,255,255,0.2); color: #fff; padding: 7px 12px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; text-decoration: none; white-space: nowrap;">
            ● Live Map
        </a>
    </div>

    <!-- 1 Bar Statistik 3 Kolom Sejajar (Hemat Ruang di HP) -->
    <div class="glass" style="display: grid; grid-template-columns: repeat(3, 1fr); border-radius: 14px; padding: 12px 6px; margin-bottom: 14px; text-align: center;">
        <div style="border-right: 1px solid var(--line); padding: 2px 6px;">
            <div style="font-size: 1.35rem; font-weight: 800; color: #166534; line-height: 1.1;">{{ $totalLaporan ?? 0 }}</div>
            <div style="font-size: 0.7rem; color: var(--muted); margin-top: 3px; font-weight: 600;">Total Laporan</div>
        </div>
        <div style="border-right: 1px solid var(--line); padding: 2px 6px;">
            <div style="font-size: 1.35rem; font-weight: 800; color: #d97706; line-height: 1.1;">{{ $laporanPending ?? 0 }}</div>
            <div style="font-size: 0.7rem; color: var(--muted); margin-top: 3px; font-weight: 600;">Pending</div>
        </div>
        <div style="padding: 2px 6px;">
            <div style="font-size: 1.35rem; font-weight: 800; color: #2563eb; line-height: 1.1;">{{ $laporanSelesai ?? 0 }}</div>
            <div style="font-size: 0.7rem; color: var(--muted); margin-top: 3px; font-weight: 600;">Selesai</div>
        </div>
    </div>

    <!-- Grid Menu Cepat 4 Kolom (Compact Mobile App Style) -->
    <div class="glass" style="border-radius: 16px; padding: 14px 10px; margin-bottom: 14px;">
        <div style="font-size: 0.78rem; font-weight: 700; color: var(--muted); margin: 0 6px 10px; text-transform: uppercase; letter-spacing: 0.5px;">Menu Operasional</div>
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px 6px; text-align: center;">
            <a href="{{ route('dlh.laporan') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #fef3c7; color: #b45309;"><svg class="i"><use href="#i-list" /></svg></span>
                <span class="sm-tile-lbl">Verifikasi</span>
            </a>
            <a href="{{ route('dlh.monitoring') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #dbeafe; color: #1d4ed8;"><svg class="i"><use href="#i-map" /></svg></span>
                <span class="sm-tile-lbl">Live Map</span>
            </a>
            <a href="{{ route('dlh.riwayat_rutin') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #f3e8ff; color: #7e22ce;"><svg class="i"><use href="#i-book" /></svg></span>
                <span class="sm-tile-lbl">Rutin</span>
            </a>
            <a href="{{ route('dlh.kelola_zona') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #ccfbf1; color: #0f766e;"><svg class="i"><use href="#i-users" /></svg></span>
                <span class="sm-tile-lbl">Zona</span>
            </a>
            <a href="{{ route('dlh.users.index') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #e0e7ff; color: #4338ca;"><svg class="i"><use href="#i-user" /></svg></span>
                <span class="sm-tile-lbl">User</span>
            </a>
            <a href="{{ route('dlh.tps.index') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #dcfce7; color: #15803d;"><svg class="i"><use href="#i-plus" /></svg></span>
                <span class="sm-tile-lbl">Kelola TPS</span>
            </a>
            <a href="{{ route('peta') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #ecfccb; color: #4d7c0f;"><svg class="i"><use href="#i-pin" /></svg></span>
                <span class="sm-tile-lbl">Peta Publik</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #f1f5f9; color: #475569;"><svg class="i"><use href="#i-user" /></svg></span>
                <span class="sm-tile-lbl">Profil</span>
            </a>
        </div>
    </div>

    <!-- Slim Akses Cepat -->
    <div style="display: flex; flex-direction: column; gap: 8px;">
        <a href="{{ route('dlh.laporan') }}" class="glass sm-row">
            <span class="sm-row-ico" style="background: #fef3c7; color: #b45309;"><svg class="i"><use href="#i-list" /></svg></span>
            <div style="flex: 1; min-width: 0;">
                <div style="font-weight: 700; font-size: 0.88rem;">Verifikasi & Tugaskan Supir</div>
                <div style="font-size: 0.74rem; color: var(--muted);">{{ $laporanPending ?? 0 }} laporan menunggu tindak lanjut</div>
            </div>
            <span style="color: var(--muted); font-size: 1.1rem;">›</span>
        </a>
        <a href="{{ route('dlh.monitoring') }}" class="glass sm-row">
            <span class="sm-row-ico" style="background: #dbeafe; color: #1d4ed8;"><svg class="i"><use href="#i-map" /></svg></span>
            <div style="flex: 1; min-width: 0;">
                <div style="font-weight: 700; font-size: 0.88rem;">Pantau Armada Live (3 Detik)</div>
                <div style="font-size: 0.74rem; color: var(--muted);">Lihat posisi truk, rute aktif, laporan & TPS</div>
            </div>
            <span style="color: var(--muted); font-size: 1.1rem;">›</span>
        </a>
    </div>
</main>

<style>
.sm-tile {
    display: flex; flex-direction: column; align-items: center; gap: 5px;
    text-decoration: none; color: inherit; padding: 6px 2px; border-radius: 12px;
    transition: transform 0.15s ease;
}
.sm-tile:active { transform: scale(0.95); }
.sm-tile-ico {
    width: 44px; height: 44px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
}
.sm-tile-ico .i { width: 20px; height: 20px; }
.sm-tile-lbl { font-size: 0.72rem; font-weight: 700; line-height: 1.2; }
.sm-row {
    display: flex; align-items: center; gap: 12px; padding: 12px 14px;
    border-radius: 12px; text-decoration: none; color: inherit;
}
.sm-row-ico {
    width: 38px; height: 38px; border-radius: 10px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
}
.sm-row-ico .i { width: 18px; height: 18px; }
</style>
@endsection
