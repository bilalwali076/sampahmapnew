@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 16px 14px 100px; max-width: 780px; margin: 0 auto;">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
        <h1 class="page-head" style="margin: 0;">Riwayat Laporan Saya</h1>
        <span style="font-size: 0.75rem; color: var(--muted); font-weight: 600;">{{ $riwayat->count() }} laporan</span>
    </div>

    <div style="display: flex; flex-direction: column; gap: 10px;">
        @forelse($riwayat as $l)

        <!-- 🛠️ COMPACT LIST VIEW (Tipis & Panjang) -->
        <div class="glass"
            style="display: flex; align-items: center; gap: 12px; padding: 10px 15px; border-radius: 8px; border-left: 4px solid {{ $l->status == 'pending' ? '#f59e0b' : ($l->status == 'diproses' ? '#3b82f6' : ($l->status == 'selesai' ? '#10b981' : '#ef4444')) }};">

            <!-- Foto Kecil (Kotak) -->
            <div style="flex: 0 0 50px; height: 50px; border-radius: 6px; overflow: hidden; background: #e5e7eb;">
                @if($l->foto)
                <img src="{{ \App\Services\SupabaseStorage::url($l->foto) }}" alt="Foto"
                    style="width: 100%; height: 100%; object-fit: cover;">
                @else
                <div
                    style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; font-size: 0.6rem; color: #6b7280; text-align: center;">
                    No<br>Pic</div>
                @endif
            </div>

            <!-- Info Tengah -->
            <div style="flex: 1; min-width: 0;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3
                        style="font-size: 0.95rem; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ $l->jenis_laporan }}
                    </h3>
                    <small
                        style="font-size: 0.7rem; color: var(--muted); flex-shrink: 0; margin-left: 10px;">{{ $l->created_at->diffForHumans() }}</small>
                </div>

                <p
                    style="font-size: 0.75rem; color: var(--muted); margin: 2px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    📍 {{ $l->alamat }}
                </p>

                <div style="margin-top: 4px;">
                    {{-- Badge Status Kecil --}}
                    @if($l->status == 'pending')
                    <span class="badge badge--menunggu" style="font-size: 0.65rem; padding: 2px 6px;">Menunggu</span>
                    @elseif($l->status == 'diproses')
                    <span class="badge badge--diproses" style="font-size: 0.65rem; padding: 2px 6px;">Diangkut</span>
                    @elseif($l->status == 'selesai')
                    <span class="badge badge--selesai" style="font-size: 0.65rem; padding: 2px 6px;">Selesai</span>
                    @elseif($l->status == 'dibatalkan')
                    <span class="badge badge--tinggi" style="font-size: 0.65rem; padding: 2px 6px;">Dibatalkan</span>
                    @else
                    <span class="badge badge--tinggi" style="font-size: 0.65rem; padding: 2px 6px;">Ditolak</span>
                    @endif
                </div>
                @if($l->status == 'dibatalkan' && $l->alasan_penolakan)
                <p style="font-size: 0.72rem; color: #991B1B; background: #FEE2E2; padding: 4px 8px; border-radius: 6px; margin: 4px 0 0 0;">
                    Alasan: {{ $l->alasan_penolakan }}
                </p>
                @endif
            </div>

            <!-- Tombol Kanan -->
            <div style="flex-shrink: 0;">
                <button class="btn btn-ghost btn-sm" style="padding: 6px 10px; font-size: 0.75rem;"
                    onclick="alert('Detail akan segera hadir!')">Detail</button>
            </div>

        </div>
        @empty
        <div style="text-align: center; padding: 40px;">
            <h3 style="color: var(--muted);">Belum ada riwayat laporan.</h3>
            <a href="{{ route('lapor') }}" class="btn btn-primary" style="margin-top: 15px;">Buat Laporan Baru</a>
        </div>
        @endforelse
    </div>
</main>
@endsection