@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 20px 15px; min-height: calc(100vh - 150px);">
    <h1 class="page-head" style="margin-bottom: 20px; font-size: 1.5rem;">Dashboard DLH</h1>

    <!-- 🔥 LIST STATISTIK (Tipis Memanjang) -->
    <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 25px;">

        <!-- Card Total Laporan -->
        <div class="glass"
            style="display: flex; align-items: center; justify-content: space-between; padding: 15px; border-radius: 8px; border-left: 4px solid #166534;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="background: #dcfce7; padding: 10px; border-radius: 50%;">
                    <svg class="i" style="color: #166534; width: 20px; height: 20px;">
                        <use href="#i-list" />
                    </svg>
                </div>
                <div>
                    <p style="font-size: 0.8rem; color: var(--muted); margin: 0;">Total Laporan</p>
                    <h3 style="font-size: 1.5rem; margin: 0; color: #166534;">{{ $totalLaporan ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <!-- Card Menunggu Verifikasi -->
        <div class="glass"
            style="display: flex; align-items: center; justify-content: space-between; padding: 15px; border-radius: 8px; border-left: 4px solid #f59e0b;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="background: #fef3c7; padding: 10px; border-radius: 50%;">
                    <svg class="i" style="color: #f59e0b; width: 20px; height: 20px;">
                        <use href="#i-clock" />
                    </svg>
                </div>
                <div>
                    <p style="font-size: 0.8rem; color: var(--muted); margin: 0;">Menunggu Verifikasi</p>
                    <h3 style="font-size: 1.5rem; margin: 0; color: #f59e0b;">{{ $laporanPending ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <!-- Card Laporan Selesai -->
        <div class="glass"
            style="display: flex; align-items: center; justify-content: space-between; padding: 15px; border-radius: 8px; border-left: 4px solid #3b82f6;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="background: #dbeafe; padding: 10px; border-radius: 50%;">
                    <svg class="i" style="color: #3b82f6; width: 20px; height: 20px;">
                        <use href="#i-check" />
                    </svg>
                </div>
                <div>
                    <p style="font-size: 0.8rem; color: var(--muted); margin: 0;">Laporan Selesai</p>
                    <h3 style="font-size: 1.5rem; margin: 0; color: #3b82f6;">{{ $laporanSelesai ?? 0 }}</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- Menu Cepat -->
    <div class="glass" style="padding: 15px; border-radius: 12px;">
        <h3 style="margin-bottom: 10px; font-size: 1rem;">Menu Cepat</h3>
        <div style="display: flex; flex-direction: column; gap: 8px;">
            <a href="{{ route('dlh.laporan') }}" class="btn btn-primary btn-sm"
                style="width: 100%; text-align: left;">Verifikasi Laporan</a>
            <a href="{{ route('dlh.monitoring') }}" class="btn btn-ghost btn-sm"
                style="width: 100%; text-align: left;">Live Tracking</a>
            <a href="{{ route('dlh.riwayat_rutin') }}" class="btn btn-ghost btn-sm"
                style="width: 100%; text-align: left;">Riwayat Rutin</a>
        </div>
    </div>
</main>
@endsection