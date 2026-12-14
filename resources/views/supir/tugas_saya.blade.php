@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 14px 14px 100px; max-width: 780px; margin: 0 auto;">

    {{-- 🔥 LOGIKA PENENTU TAB (DIPINDAH KE PALING ATAS) 🔥 --}}
    @php
    $isLaporanWarga = request()->routeIs('supir.tugas_laporan') || request()->routeIs('supir.dashboard');
    @endphp

    {{-- 🔥 BANNER INFORMASI PROGRES SUPIR (HANYA MUNCUL DI TAB RUTIN) 🔥 --}}
    @if(!$isLaporanWarga)
    <div style="background: linear-gradient(135deg, #064E3B 0%, #059669 100%); color: #fff; padding: 14px 16px; border-radius: 14px; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; gap: 12px; box-shadow: 0 6px 16px rgba(5,150,105,0.2);">
        <div style="min-width: 0;">
            <div style="font-size: 0.7rem; opacity: 0.85; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Zona: {{ Auth::user()->zona_tugas ?? 'Belum diset' }}</div>
            <h1 style="margin: 2px 0 0; font-size: 1.05rem; font-weight: 800; color: #fff;">Halo, {{ Auth::user()->name }}</h1>
        </div>
        <div style="text-align: right; flex-shrink: 0; background: rgba(255,255,255,0.18); padding: 6px 12px; border-radius: 10px;">
            <div style="font-size: 1rem; font-weight: 800; line-height: 1.1;">{{ count($sudahSelesaiHariIni) }}/{{ $tpsRutin->count() }}</div>
            <div style="font-size: 0.65rem; opacity: 0.9;">Selesai</div>
        </div>
    </div>
    @else
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
        <h1 class="page-head" style="margin: 0;">Daftar Tugas Saya</h1>
        <span style="font-size: 0.75rem; color: var(--muted); font-weight: 600;">{{ $tugas->count() }} aktif</span>
    </div>
    @endif
    {{-- 🔥 AKHIR BANNER 🔥 --}}

    @if(session('success'))
    <div
        style="background: var(--em-soft); color: var(--em-ink); padding: 10px 14px; border-radius: 10px; margin-bottom: 12px; font-size: 0.84rem; font-weight: 600;">
        {{ session('success') }}
    </div>
    @endif

    <!-- 🔥 SEGMENTED PILL TABS -->
    <div class="sm-seg">
        <a href="{{ route('supir.tugas_rutin') }}" class="{{ !$isLaporanWarga ? 'is-active' : '' }}">
            Tugas Rutin
        </a>
        <a href="{{ route('supir.tugas_laporan') }}" class="{{ $isLaporanWarga ? 'is-active' : '' }}">
            Laporan Warga
        </a>
    </div>

    <!-- ISI KONTEN -->
    <div style="display: flex; flex-direction: column; gap: 10px;">
        @if($isLaporanWarga)
        {{-- ========================================== --}}
        {{-- TAMPILAN LAPORAN WARGA (LIST VIEW)       --}}
        {{-- ========================================== --}}
        @forelse($tugas as $t)
        <div class="glass"
            style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px; padding: 12px; border-radius: 8px; border-left: 4px solid #166534;">

            <!-- Foto Kecil -->
            <div style="flex: 0 0 50px; height: 50px; border-radius: 6px; overflow: hidden; background: #e5e7eb;">
                @if($t->laporan && $t->laporan->foto)
                <img src="{{ \App\Services\SupabaseStorage::url($t->laporan->foto) }}" alt="Foto"
                    style="width: 100%; height: 100%; object-fit: cover;">
                @else
                <div
                    style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; font-size: 0.6rem; color: #6b7280; text-align: center;">
                    No<br>Pic</div>
                @endif
            </div>

            <!-- Info Tengah -->
            <div style="flex: 1; min-width: 150px;">
                <h3
                    style="font-size: 0.95rem; margin: 0 0 2px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    {{ $t->laporan->jenis_laporan ?? 'Tugas Angkut' }}
                </h3>
                <p
                    style="font-size: 0.75rem; color: var(--muted); margin: 0 0 2px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    📍 {{ $t->laporan->alamat ?? 'Lokasi TPS' }}
                </p>
                <p style="font-size: 0.7rem; color: #166534; font-weight: bold; margin: 0;">
                    🚛 {{ $t->armada->plat_nomor ?? 'Armada' }}
                </p>
            </div>

            <!-- Tombol Aksi Kanan -->
            <div style="display: flex; flex-direction: column; gap: 5px; flex-shrink: 0; min-width: 120px;">

                {{-- Baris 1: Tombol Maps & Peta --}}
                <div style="display: flex; gap: 5px;">
                    @if($t->laporan)
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $t->laporan->latitude }},{{ $t->laporan->longitude }}"
                        target="_blank" class="btn btn-primary btn-sm"
                        style="flex: 1; padding: 4px 6px; font-size: 0.65rem; text-align: center;">🗺️ Maps</a>

                    <form action="{{ route('supir.mulai', $t->id) }}" method="POST" style="flex: 1; margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm"
                            style="width: 100%; padding: 4px 6px; font-size: 0.65rem;">📍 Peta</button>
                    </form>
                    @endif
                </div>

                {{-- Baris 2: Form Upload Foto --}}
                <form action="{{ route('supir.selesai', $t->id) }}" method="POST" enctype="multipart/form-data"
                    style="margin: 0;">
                    @csrf
                    <input type="file" name="foto_bukti" accept="image/*" required style="display: none;"
                        id="file-{{ $t->id }}">
                    <label for="file-{{ $t->id }}" class="btn btn-ghost btn-sm"
                        style="padding: 4px 8px; font-size: 0.65rem; width: 100%; cursor: pointer; display: block; text-align: center; margin-bottom: 4px;">📸
                        Pilih Foto</label>
                    <button type="submit" class="btn btn-primary btn-sm"
                        style="padding: 4px 8px; font-size: 0.65rem; width: 100%;">✅ Selesai</button>
                </form>
            </div>
        </div>
        @empty
        <p style="text-align: center; padding: 20px; color: var(--muted);">Belum ada tugas laporan warga saat ini.</p>
        @endforelse

        @else
        {{-- ========================================== --}}
        {{-- TAMPILAN TUGAS RUTIN (LIST VIEW)         --}}
        {{-- ========================================== --}}
        @if($tpsRutin->count() > 0)
        @foreach($tpsRutin as $tps)
        <div class="glass"
            style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px; padding: 12px; border-radius: 8px; border-left: 4px solid #166534;">

            <!-- Info Kiri -->
            <div style="flex: 1; min-width: 150px;">
                <h3
                    style="font-size: 0.95rem; margin: 0 0 2px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    {{ $tps->nama }}
                </h3>
                <p style="font-size: 0.75rem; color: var(--muted); margin: 0;">
                    Kec. {{ $tps->kecamatan }}
                </p>
            </div>

            <!-- Tombol Aksi Kanan -->
            <div style="display: flex; flex-direction: column; gap: 5px; flex-shrink: 0; min-width: 100px;">
                @if(in_array((int) $tps->id, array_map('intval', $sudahSelesaiHariIni)))
                <div
                    style="background: #e5e7eb; padding: 6px; border-radius: 6px; text-align: center; color: #6b7280; font-weight: bold; font-size: 0.7rem;">
                    ✅ Selesai
                </div>
                @else
                <a href="/peta?lat={{ $tps->latitude }}&lng={{ $tps->longitude }}&tps_id={{ $tps->id }}"
                    class="btn btn-primary btn-sm"
                    style="padding: 4px 8px; font-size: 0.7rem; text-align: center; text-decoration: none;">🗺️
                    Navigasi</a>

                <form action="{{ route('supir.selesai_rutin', $tps->id) }}" method="POST" enctype="multipart/form-data"
                    style="margin: 0;">
                    @csrf
                    <input type="file" name="foto_bukti" accept="image/*" required style="display: none;"
                        id="file-rutin-{{ $tps->id }}">
                    <label for="file-rutin-{{ $tps->id }}" class="btn btn-ghost btn-sm"
                        style="padding: 4px 8px; font-size: 0.7rem; width: 100%; cursor: pointer; display: block; text-align: center;">📸
                        Pilih Foto</label>
                    <button type="submit" class="btn btn-primary btn-sm"
                        style="padding: 4px 8px; font-size: 0.7rem; width: 100%; margin-top: 4px;">✅ Selesai</button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
        @else
        <p style="text-align: center; padding: 20px; color: var(--muted);">Belum ada tugas rutin hari ini.</p>
        @endif
        @endif
    </div>

</main>
@push('js')
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Cek apakah user yang login adalah supir
    @if(Auth::check() && Auth::user()->role === 'supir')

    if (navigator.geolocation) {
        // Minta izin lokasi
        navigator.geolocation.getCurrentPosition(function() {
            console.log("GPS diizinkan. Mulai mengirim lokasi...");

            // Kirim lokasi tiap 5 detik
            setInterval(function() {
                navigator.geolocation.getCurrentPosition(function(position) {
                    fetch("{{ route('api.tracking') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content || "{{ csrf_token() }}",
                                "Accept": "application/json"
                            },
                            credentials: "same-origin",
                            body: JSON.stringify({
                                latitude: position.coords.latitude,
                                longitude: position.coords.longitude,
                                armada_id: 1 // Sesuaikan ID armada ini dengan ID milik supir
                            })
                        })
                        .then(response => response.json())
                        .then(data => console.log("GPS terkirim:", data))
                        .catch(err => console.error("Gagal kirim GPS:", err));
                });
            }, 3000); // 3 detik

        }, function(error) {
            console.warn("Izin GPS ditolak atau tidak tersedia:", error.message);
        });
    }
    @endif
});
</script>
@endpush
@endsection