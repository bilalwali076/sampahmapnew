@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 40px 20px; min-height: calc(100vh - 150px);">

    <div style="text-align: center; margin-bottom: 40px;">
        <h1 class="page-head" style="font-size: 2rem; color: var(--em-ink); margin-bottom: 10px;">
            Selamat Datang, {{ auth()->user()->name }}! 👋
        </h1>
        <p style="color: var(--muted); font-size: 1.1rem;">
            Anda masuk sebagai
            <span
                style="background: var(--em-soft); color: var(--em-ink); padding: 4px 12px; border-radius: 20px; font-weight: bold; text-transform: capitalize;">
                {{ auth()->user()->role }}
            </span>
        </p>
    </div>

    <!-- Menu Cepat Berdasarkan Role -->
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; max-width: 900px; margin: 0 auto;">

        {{-- 1. MENU UNTUK WARGA (MASYARAKAT) --}}
        @if(auth()->user()->role === 'masyarakat')
        <a href="{{ route('lapor') }}" class="glass hover-card"
            style="padding: 30px 20px; border-radius: 12px; text-align: center; text-decoration: none; color: inherit; border: 2px solid transparent;">
            <div style="font-size: 3rem; margin-bottom: 15px;">📢</div>
            <h3 style="font-weight: bold; font-size: 1.2rem; color: var(--em-ink); margin-bottom: 8px;">Laporkan Sampah
            </h3>
            <p style="font-size: 0.9rem; color: var(--muted);">Buat laporan baru untuk penjemputan sampah.</p>
        </a>

        <a href="{{ route('riwayat') }}" class="glass hover-card"
            style="padding: 30px 20px; border-radius: 12px; text-align: center; text-decoration: none; color: inherit; border: 2px solid transparent;">
            <div style="font-size: 3rem; margin-bottom: 15px;">📋</div>
            <h3 style="font-weight: bold; font-size: 1.2rem; color: var(--em-ink); margin-bottom: 8px;">Riwayat Saya
            </h3>
            <p style="font-size: 0.9rem; color: var(--muted);">Pantau status laporan sampah yang Anda buat.</p>
        </a>

        {{-- 2. MENU UNTUK SUPIR --}}
        @elseif(auth()->user()->role === 'supir')

        <a href="{{ auth()->user()->role === 'supir' ? route('supir.tugas_rutin') : '#' }}" class="glass hover-card"
            style="padding: 30px 20px; border-radius: 12px; text-align: center; text-decoration: none; color: inherit; border: 2px solid transparent; grid-column: 1 / -1;">
            <div style="font-size: 3rem; margin-bottom: 15px;">🚛</div>
            <h3 style="font-weight: bold; font-size: 1.2rem; color: var(--em-ink); margin-bottom: 8px;">Daftar Tugas
                Saya</h3>
            <p style="font-size: 0.9rem; color: var(--muted);">Mulai navigasi dan selesaikan penjemputan sampah hari
                ini.</p>
        </a>

        {{-- 3. MENU UNTUK DLH --}}
        @elseif(auth()->user()->role === 'dlh')
        <a href="{{ route('dlh.laporan') }}" class="glass hover-card"
            style="padding: 30px 20px; border-radius: 12px; text-align: center; text-decoration: none; color: inherit; border: 2px solid transparent;">
            <div style="font-size: 3rem; margin-bottom: 15px;">✅</div>
            <h3 style="font-weight: bold; font-size: 1.2rem; color: var(--em-ink); margin-bottom: 8px;">Verifikasi
                Laporan</h3>
            <p style="font-size: 0.9rem; color: var(--muted);">Periksa dan tugaskan supir untuk laporan warga.</p>
        </a>

        <a href="{{ route('dlh.monitoring') }}" class="glass hover-card"
            style="padding: 30px 20px; border-radius: 12px; text-align: center; text-decoration: none; color: inherit; border: 2px solid transparent;">
            <div style="font-size: 3rem; margin-bottom: 15px;">📍</div>
            <h3 style="font-weight: bold; font-size: 1.2rem; color: var(--em-ink); margin-bottom: 8px;">Live Tracking
            </h3>
            <p style="font-size: 0.9rem; color: var(--muted);">Pantau posisi armada dan supir di lapangan.</p>
        </a>
        @endif

        {{-- Menu Peta (Untuk Semua Role) --}}
        <a href="{{ route('peta') }}" class="glass hover-card"
            style="padding: 30px 20px; border-radius: 12px; text-align: center; text-decoration: none; color: inherit; border: 2px solid transparent;">
            <div style="font-size: 3rem; margin-bottom: 15px;">🗺️</div>
            <h3 style="font-weight: bold; font-size: 1.2rem; color: var(--em-ink); margin-bottom: 8px;">Peta Sampah</h3>
            <p style="font-size: 0.9rem; color: var(--muted);">Lihat persebaran TPS dan TPA di Palembang.</p>
        </a>
    </div>
</main>

<!-- Tambahan CSS Khusus untuk Efek Hover di Dashboard -->
<style>
.hover-card {
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 15px rgba(5, 150, 105, 0.15);
    /* Warna hijau khas aplikasi */
    border-color: var(--em-soft) !important;
    background: #ffffff;
}
</style>
@endsection