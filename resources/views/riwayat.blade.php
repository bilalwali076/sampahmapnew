@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 16px 14px 100px; max-width: 780px; margin: 0 auto;">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
        <h1 class="page-head" style="margin: 0;">Riwayat Laporan Saya</h1>
        <span style="font-size: 0.75rem; color: var(--muted); font-weight: 600;">{{ $riwayat->count() }} laporan</span>
    </div>

    <div style="display: flex; flex-direction: column; gap: 10px;">
        @forelse($riwayat as $l)
        @php
            $p = $l->penugasan;
            $fotoAwal = $l->foto ? \App\Services\SupabaseStorage::url($l->foto) : '';
            $fotoBukti = ($p && $p->foto_bukti) ? \App\Services\SupabaseStorage::url($p->foto_bukti) : '';
        @endphp

        <div class="glass"
            style="display: flex; align-items: center; gap: 12px; padding: 10px 15px; border-radius: 8px; border-left: 4px solid {{ $l->status == 'pending' ? '#f59e0b' : ($l->status == 'diproses' ? '#3b82f6' : ($l->status == 'selesai' ? '#10b981' : '#ef4444')) }};">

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
                @if(in_array($l->status, ['dibatalkan', 'ditolak']) && $l->alasan_penolakan)
                <p style="font-size: 0.72rem; color: #991B1B; background: #FEE2E2; padding: 4px 8px; border-radius: 6px; margin: 4px 0 0 0;">
                    Alasan: {{ $l->alasan_penolakan }}
                </p>
                @endif
            </div>

            <div style="flex-shrink: 0;">
                <button type="button" class="btn btn-ghost btn-sm" style="padding: 6px 10px; font-size: 0.75rem;"
                    onclick="openDetail(this)"
                    data-jenis="{{ $l->jenis_laporan }}"
                    data-alamat="{{ $l->alamat }}"
                    data-deskripsi="{{ $l->deskripsi }}"
                    data-status="{{ $l->status }}"
                    data-alasan="{{ $l->alasan_penolakan }}"
                    data-tanggal="{{ $l->created_at->format('d M Y H:i') }}"
                    data-foto="{{ $fotoAwal }}"
                    data-foto-bukti="{{ $fotoBukti }}"
                    data-supir="{{ $p?->supir?->name ?? '' }}"
                    data-armada="{{ $p?->armada?->plat_nomor ?? '' }}">Detail</button>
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

<div id="detailModal" style="display:none; position:fixed; inset:0; z-index:2500; background:rgba(0,0,0,0.55); align-items:center; justify-content:center; padding:16px;">
    <div class="glass" style="width:100%; max-width:520px; max-height:88vh; overflow-y:auto; border-radius:14px; padding:16px; position:relative; background:var(--card); color:var(--ink);">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
            <h3 id="dJenis" style="font-size:1.05rem; margin:0;">Detail Laporan</h3>
            <button type="button" onclick="closeDetail()" class="btn btn-ghost btn-sm" style="padding:4px 10px;">✕</button>
        </div>

        <p style="font-size:0.78rem; color:var(--muted); margin:0 0 8px;" id="dMeta"></p>
        <p style="font-size:0.85rem; margin:4px 0;" id="dAlamat"></p>
        <p style="font-size:0.85rem; margin:4px 0 10px;" id="dDeskripsi"></p>

        <div id="dAlasanBox" style="display:none; font-size:0.8rem; color:#991B1B; background:#FEE2E2; padding:8px 10px; border-radius:8px; margin-bottom:10px;"></div>

        <div style="margin-bottom:10px;">
            <small style="font-weight:700; color:var(--ink-2);">Foto Laporan Awal</small>
            <div id="dFotoWrap" style="margin-top:4px;"></div>
        </div>

        <div style="border-top:1px solid var(--line); padding-top:10px;">
            <small style="font-weight:700; color:var(--em-ink);">Bukti Sampah Sudah Bersih (Supir)</small>
            <p id="dSupirInfo" style="font-size:0.78rem; color:var(--muted); margin:4px 0;"></p>
            <div id="dBuktiWrap" style="margin-top:4px;"></div>
        </div>
    </div>
</div>

<script>
function openDetail(btn) {
    const d = btn.dataset;
    document.getElementById('dJenis').textContent = d.jenis || 'Detail Laporan';
    document.getElementById('dMeta').textContent = 'Tanggal: ' + (d.tanggal || '-') + ' • Status: ' + (d.status || '-');
    document.getElementById('dAlamat').textContent = '📍 ' + (d.alamat || '-');
    document.getElementById('dDeskripsi').textContent = d.deskripsi || '-';

    const alasanBox = document.getElementById('dAlasanBox');
    if (d.alasan) {
        alasanBox.style.display = 'block';
        alasanBox.textContent = 'Alasan: ' + d.alasan;
    } else {
        alasanBox.style.display = 'none';
    }

    const fotoWrap = document.getElementById('dFotoWrap');
    if (d.foto) {
        fotoWrap.innerHTML = '<img src="' + d.foto + '" alt="Foto Laporan" style="width:100%; max-height:220px; object-fit:cover; border-radius:8px;">';
    } else {
        fotoWrap.innerHTML = '<div style="font-size:0.8rem; color:var(--muted); padding:8px; background:var(--card-2); border-radius:8px;">Tidak ada foto laporan awal.</div>';
    }

    const supirInfo = document.getElementById('dSupirInfo');
    const buktiWrap = document.getElementById('dBuktiWrap');
    if (d.supir || d.armada) {
        supirInfo.textContent = 'Supir: ' + (d.supir || '-') + (d.armada ? ' • Armada: ' + d.armada : '');
    } else {
        supirInfo.textContent = '';
    }

    if (d.fotoBukti) {
        buktiWrap.innerHTML = '<img src="' + d.fotoBukti + '" alt="Bukti Bersih" style="width:100%; max-height:240px; object-fit:cover; border-radius:8px;">';
    } else if (d.status === 'selesai') {
        buktiWrap.innerHTML = '<div style="font-size:0.8rem; color:var(--muted); padding:8px; background:var(--card-2); border-radius:8px;">Foto bukti belum tersedia.</div>';
    } else {
        buktiWrap.innerHTML = '<div style="font-size:0.8rem; color:var(--muted); padding:8px; background:var(--card-2); border-radius:8px;">Belum ada foto bukti (laporan belum selesai/dibatalkan).</div>';
    }

    document.getElementById('detailModal').style.display = 'flex';
}

function closeDetail() {
    document.getElementById('detailModal').style.display = 'none';
}

document.getElementById('detailModal')?.addEventListener('click', function (e) {
    if (e.target === this) closeDetail();
});
</script>
@endsection