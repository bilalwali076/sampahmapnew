@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding-bottom: 100px;">

    {{-- 🔥 LOGIKA PENENTU TAB (DIPINDAH KE PALING ATAS) 🔥 --}}
    @php
    $isLaporanWarga = request()->routeIs('supir.tugas_laporan') || request()->routeIs('supir.dashboard');
    @endphp

    <h1 class="page-head" style="margin-bottom: 20px;">Daftar Tugas Saya</h1>

    {{-- 🔥 BANNER INFORMASI PROGRES SUPIR (HANYA MUNCUL DI TAB RUTIN) 🔥 --}}
    @if(!$isLaporanWarga)
    <div
        style="background: #e0f2fe; border-left: 4px solid #0284c7; padding: 15px; border-radius: 8px; margin-bottom: 20px; color: #0369a1;">
        <h3 style="margin: 0 0 5px 0; font-size: 1rem; font-weight: bold;">Halo, {{ Auth::user()->name }}! 👋</h3>
        <p style="margin: 0; font-size: 0.85rem;">
            Zona Tugas: <strong>{{ Auth::user()->zona_tugas ?? 'Belum diset' }}</strong> <br>
            Progres Hari Ini: <strong>{{ count($sudahSelesaiHariIni) }} dari {{ $tpsRutin->count() }}</strong> TPS telah
            diselesaikan.
        </p>
    </div>
    @endif
    {{-- 🔥 AKHIR BANNER 🔥 --}}

    @if(session('success'))
    <div
        style="background: var(--em-soft); color: var(--em-ink); padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
    @endif

    <!-- 🔥 TOMBOL TAB SIMPEL -->
    <div style="display: flex; gap: 10px; margin-bottom: 20px;">
        <a href="{{ route('supir.tugas_rutin') }}" class="btn {{ !$isLaporanWarga ? 'btn-primary' : 'btn-ghost' }}"
            style="flex: 1; text-align: center; padding: 10px; border-radius: 8px; font-weight: bold; font-size: 0.9rem;">
            📍 Tugas Rutin
        </a>
        <a href="{{ route('supir.tugas_laporan') }}" class="btn {{ $isLaporanWarga ? 'btn-primary' : 'btn-ghost' }}"
            style="flex: 1; text-align: center; padding: 10px; border-radius: 8px; font-weight: bold; font-size: 0.9rem;">
            📋 Laporan Warga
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
            }, 15000); // 15 detik

        }, function(error) {
            console.warn("Izin GPS ditolak atau tidak tersedia:", error.message);
        });
    }
    @endif
});
</script>
@endpush
@endsection