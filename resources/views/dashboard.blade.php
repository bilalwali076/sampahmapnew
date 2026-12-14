@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 16px 14px 100px; max-width: 760px; margin: 0 auto;">

    <!-- Slim Welcome Banner (Gojek-style) -->
    <div style="background: linear-gradient(135deg, #064E3B 0%, #059669 100%); color: #fff; border-radius: 16px; padding: 16px 18px; margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px; box-shadow: 0 6px 18px rgba(5,150,105,0.22);">
        <div style="min-width: 0;">
            <div style="font-size: 0.72rem; opacity: 0.85; text-transform: uppercase; letter-spacing: 0.6px; font-weight: 700;">
                {{ auth()->user()->role === 'dlh' ? 'Panel Admin DLH' : (auth()->user()->role === 'supir' ? 'Panel Supir Armada' : 'Warga Palembang') }}
            </div>
            <h1 style="font-size: 1.15rem; font-weight: 800; margin: 2px 0 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #fff;">
                Halo, {{ auth()->user()->name }}
            </h1>
        </div>
        <span style="background: rgba(255,255,255,0.18); backdrop-filter: blur(6px); padding: 5px 11px; border-radius: 999px; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; flex-shrink: 0;">
            {{ auth()->user()->role }}
        </span>
    </div>

    <!-- Compact Icon Grid Menu (4 kolom di HP) -->
    <div class="glass" style="border-radius: 16px; padding: 14px 10px; margin-bottom: 16px;">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px 6px; text-align: center;">
            @if(auth()->user()->role === 'masyarakat')
            <a href="{{ route('lapor') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #dcfce7; color: #15803d;"><svg class="i"><use href="#i-plus" /></svg></span>
                <span class="sm-tile-lbl">Lapor</span>
            </a>
            <a href="{{ route('riwayat') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #dbeafe; color: #1d4ed8;"><svg class="i"><use href="#i-list" /></svg></span>
                <span class="sm-tile-lbl">Riwayat</span>
            </a>
            <a href="{{ route('peta') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #fef3c7; color: #b45309;"><svg class="i"><use href="#i-map" /></svg></span>
                <span class="sm-tile-lbl">Peta TPS</span>
            </a>
            <a href="{{ route('edukasi') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #f3e8ff; color: #7e22ce;"><svg class="i"><use href="#i-book" /></svg></span>
                <span class="sm-tile-lbl">Edukasi</span>
            </a>

            @elseif(auth()->user()->role === 'supir')
            <a href="{{ route('supir.tugas_rutin') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #dcfce7; color: #15803d;"><svg class="i"><use href="#i-home" /></svg></span>
                <span class="sm-tile-lbl">Tugas Rutin</span>
            </a>
            <a href="{{ route('supir.tugas_laporan') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #fee2e2; color: #dc2626;"><svg class="i"><use href="#i-list" /></svg></span>
                <span class="sm-tile-lbl">Tugas Warga</span>
            </a>
            <a href="{{ route('peta') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #dbeafe; color: #1d4ed8;"><svg class="i"><use href="#i-map" /></svg></span>
                <span class="sm-tile-lbl">Peta</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #f3e8ff; color: #7e22ce;"><svg class="i"><use href="#i-user" /></svg></span>
                <span class="sm-tile-lbl">Profil</span>
            </a>

            @elseif(auth()->user()->role === 'dlh')
            <a href="{{ route('dlh.dashboard') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #dcfce7; color: #15803d;"><svg class="i"><use href="#i-home" /></svg></span>
                <span class="sm-tile-lbl">Ringkasan</span>
            </a>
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
                <span class="sm-tile-ico" style="background: #fce7f3; color: #be185d;"><svg class="i"><use href="#i-plus" /></svg></span>
                <span class="sm-tile-lbl">TPS</span>
            </a>
            <a href="{{ route('peta') }}" class="sm-tile">
                <span class="sm-tile-ico" style="background: #ecfccb; color: #4d7c0f;"><svg class="i"><use href="#i-pin" /></svg></span>
                <span class="sm-tile-lbl">Peta Publik</span>
            </a>
            @endif
        </div>
    </div>

    <!-- Slim Quick Action List -->
    <div style="display: flex; flex-direction: column; gap: 8px;">
        <a href="{{ route('peta') }}" class="glass sm-row">
            <span class="sm-row-ico" style="background: #dcfce7; color: #15803d;"><svg class="i"><use href="#i-map" /></svg></span>
            <div style="flex: 1; min-width: 0;">
                <div style="font-weight: 700; font-size: 0.9rem;">Peta Sebaran TPS Palembang</div>
                <div style="font-size: 0.75rem; color: var(--muted);">Lihat lokasi TPS terdekat & pantau armada</div>
            </div>
            <span style="color: var(--muted); font-size: 1.1rem;">›</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="glass sm-row">
            <span class="sm-row-ico" style="background: #dbeafe; color: #1d4ed8;"><svg class="i"><use href="#i-user" /></svg></span>
            <div style="flex: 1; min-width: 0;">
                <div style="font-weight: 700; font-size: 0.9rem;">Pengaturan Akun & Profil</div>
                <div style="font-size: 0.75rem; color: var(--muted);">Perbarui nama, email, atau kata sandi</div>
            </div>
            <span style="color: var(--muted); font-size: 1.1rem;">›</span>
        </a>
    </div>
</main>

<style>
.sm-tile {
    display: flex; flex-direction: column; align-items: center; gap: 6px;
    text-decoration: none; color: inherit; padding: 6px 4px; border-radius: 12px;
    transition: transform 0.15s ease, background 0.15s ease;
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
    transition: transform 0.15s ease;
}
.sm-row:active { transform: scale(0.99); }
.sm-row-ico {
    width: 38px; height: 38px; border-radius: 10px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
}
.sm-row-ico .i { width: 18px; height: 18px; }
</style>
@endsection
