@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 40px 20px; min-height: calc(100vh - 150px);">
    <h1 class="page-head" style="margin-bottom: 20px;">📋 Riwayat Laporan Rutin TPS</h1>

    <div class="report-grid">
        @forelse($riwayat as $r)
        <article class="rcard glass">
            <div class="rcard-media">
                {{-- 🔥 Ubah $r->foto jadi $r->foto_bukti --}}
                @if($r->foto_bukti)
                <img src="{{ \App\Services\SupabaseStorage::url($r->foto_bukti) }}" alt="Bukti Rutin">
                @else
                <div class="rcard-empty">Tanpa Foto</div>
                @endif
            </div>
            <div class="rcard-body">
                <span class="badge"
                    style="background: #166534; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; margin-bottom: 10px; display: inline-block;">Rutin
                    TPS</span>

                {{-- 🔥 Karena penugasan tidak nyimpen alamat/deskripsi langsung, kita pakai teks statis dari relasi TPS --}}
                <h3 style="font-size: 1.1rem; margin-bottom: 8px;">Tugas Rutin TPS</h3>
                <p class="rcard-loc" style="font-size: 0.875rem; color: var(--muted); margin-bottom: 15px;">
                    <svg class="i" style="width: 14px; height: 14px;">
                        <use href="#i-pin" />
                    </svg>
                    Pengangkutan sampah rutin telah diselesaikan.
                </p>

                <div
                    style="border-top: 1px solid var(--line); padding-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                    <div style="font-size: 0.875rem;">
                        {{-- 🔥 Ubah $r->user->name jadi $r->supir->name --}}
                        <strong>Supir:</strong> {{ $r->supir->name ?? 'Supir' }}
                    </div>
                    <div style="font-size: 0.75rem; color: var(--muted);">
                        {{-- 🔥 Ubah tanggal ke tanggal_selesai --}}
                        {{ \Carbon\Carbon::parse($r->tanggal_selesai)->format('d M Y, H:i') }}
                    </div>
                </div>
            </div>
        </article>
        @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
            <h3>Belum ada laporan rutin.</h3>
            <p style="color: var(--muted);">Laporan dari supir akan muncul di sini setelah mereka mengunggah bukti foto.
            </p>
        </div>
        @endforelse
    </div>

    <div style="margin-top: 30px;">
        {{ $riwayat->links() }}
    </div>
</main>
@endsection