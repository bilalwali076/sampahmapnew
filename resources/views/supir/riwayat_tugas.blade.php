@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 16px 14px 100px; max-width: 820px; margin: 0 auto;">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
        <h1 class="page-head" style="margin: 0;">Riwayat Tugas Saya</h1>
        <span style="font-size: 0.75rem; color: var(--muted); font-weight: 600;">
            {{ $riwayatWarga->count() + $riwayatRutin->count() }} selesai
        </span>
    </div>

    <!-- BAGIAN 1: RIWAYAT TUGAS LAPORAN WARGA -->
    <section style="margin-bottom: 24px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
            <h2 style="font-size: 0.95rem; font-weight: 800; margin: 0; color: var(--text);">Riwayat Tugas (Laporan Warga)</h2>
            <span style="background: #dbeafe; color: #1d4ed8; padding: 2px 9px; border-radius: 999px; font-size: 0.7rem; font-weight: 700;">
                {{ $riwayatWarga->count() }} tugas
            </span>
        </div>

        <div style="display: flex; flex-direction: column; gap: 8px;">
            @forelse($riwayatWarga as $item)
            <article class="glass"
                style="display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 12px; border-left: 4px solid #2563eb;">
                <div style="flex: 0 0 54px; height: 54px; border-radius: 10px; overflow: hidden; background: #e5e7eb;">
                    @if($item->foto_bukti)
                    <img src="{{ \App\Services\SupabaseStorage::url($item->foto_bukti) }}" alt="Bukti Angkut"
                        style="width: 100%; height: 100%; object-fit: cover;">
                    @elseif($item->laporan && $item->laporan->foto)
                    <img src="{{ \App\Services\SupabaseStorage::url($item->laporan->foto) }}" alt="Foto Laporan"
                        style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                    <div style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; font-size: 0.65rem; color: #6b7280; text-align: center;">No<br>Pic</div>
                    @endif
                </div>

                <div style="flex: 1; min-width: 0;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <h3 style="font-size: 0.9rem; margin: 0; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $item->laporan->jenis_laporan ?? 'Tugas Laporan Warga' }}
                        </h3>
                        <span style="background: #dcfce7; color: #166534; padding: 2px 8px; border-radius: 999px; font-size: 0.65rem; font-weight: 700; flex-shrink: 0;">Selesai</span>
                    </div>
                    <p style="font-size: 0.76rem; color: var(--muted); margin: 2px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ $item->laporan->alamat ?? 'Lokasi laporan warga' }}
                    </p>
                    <small style="font-size: 0.7rem; color: var(--muted);">
                        Armada: <strong>{{ $item->armada->plat_nomor ?? '-' }}</strong> ·
                        {{ $item->updated_at ? $item->updated_at->format('d M Y, H:i') : '-' }}
                    </small>
                </div>
            </article>
            @empty
            <div class="glass" style="padding: 18px; text-align: center; border-radius: 12px; color: var(--muted); font-size: 0.82rem;">
                Belum ada riwayat tugas laporan warga yang selesai.
            </div>
            @endforelse
        </div>
    </section>

    <!-- BAGIAN 2: RIWAYAT TUGAS RUTIN TPS -->
    <section>
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
            <h2 style="font-size: 0.95rem; font-weight: 800; margin: 0; color: var(--text);">Riwayat Tugas Rutin (TPS)</h2>
            <span style="background: #dcfce7; color: #166534; padding: 2px 9px; border-radius: 999px; font-size: 0.7rem; font-weight: 700;">
                {{ $riwayatRutin->count() }} tugas
            </span>
        </div>

        <div style="display: flex; flex-direction: column; gap: 8px;">
            @forelse($riwayatRutin as $item)
            <article class="glass"
                style="display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 12px; border-left: 4px solid #166534;">
                <div style="flex: 0 0 54px; height: 54px; border-radius: 10px; overflow: hidden; background: #e5e7eb;">
                    @if($item->foto_bukti)
                    <img src="{{ \App\Services\SupabaseStorage::url($item->foto_bukti) }}" alt="Bukti Rutin"
                        style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                    <div style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; font-size: 0.65rem; color: #6b7280; text-align: center;">No<br>Pic</div>
                    @endif
                </div>

                <div style="flex: 1; min-width: 0;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <h3 style="font-size: 0.9rem; margin: 0; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $item->jadwalRutin->tps->nama ?? 'Tugas Rutin TPS' }}
                        </h3>
                        <span style="background: #dcfce7; color: #166534; padding: 2px 8px; border-radius: 999px; font-size: 0.65rem; font-weight: 700; flex-shrink: 0;">Selesai</span>
                    </div>
                    <p style="font-size: 0.76rem; color: var(--muted); margin: 2px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ $item->jadwalRutin->tps->alamat ?? 'Pengangkutan rutin TPS' }}
                    </p>
                    <small style="font-size: 0.7rem; color: var(--muted);">
                        Armada: <strong>{{ $item->armada->plat_nomor ?? '-' }}</strong> ·
                        {{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') : ($item->updated_at ? $item->updated_at->format('d M Y') : '-') }}
                    </small>
                </div>
            </article>
            @empty
            <div class="glass" style="padding: 18px; text-align: center; border-radius: 12px; color: var(--muted); font-size: 0.82rem;">
                Belum ada riwayat tugas rutin TPS yang selesai.
            </div>
            @endforelse
        </div>
    </section>
</main>
@endsection
