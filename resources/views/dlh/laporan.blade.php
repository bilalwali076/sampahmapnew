@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 16px 14px 100px; max-width: 820px; margin: 0 auto;">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
        <h1 class="page-head" style="margin: 0; font-size: 1.2rem;">Verifikasi Laporan Warga</h1>
        <span style="font-size: 0.75rem; color: var(--muted); font-weight: 600;">{{ $laporan->count() }} laporan</span>
    </div>

    @if(session('success'))
    <div style="background: var(--em-soft); color: var(--em-ink); padding: 10px 14px; border-radius: 10px; margin-bottom: 14px; font-size: 0.85rem;">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div style="background: var(--rose-soft); color: var(--rose-ink); padding: 10px 14px; border-radius: 10px; margin-bottom: 14px; font-size: 0.85rem;">
        {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div style="background: var(--rose-soft); color: var(--rose-ink); padding: 10px 14px; border-radius: 10px; margin-bottom: 14px; font-size: 0.85rem;">
        {{ $errors->first() }}
    </div>
    @endif

    <div style="display: flex; flex-direction: column; gap: 10px;">
        @forelse($laporan as $l)
        @php
            $isBatal = in_array($l->status, ['dibatalkan', 'ditolak']);
            $borderColor = $l->status == 'pending' ? '#f59e0b' : ($l->status == 'diproses' ? '#3b82f6' : ($isBatal ? '#ef4444' : '#10b981'));
            $badgeClass = $l->status == 'pending' ? 'menunggu' : ($l->status == 'diproses' ? 'diproses' : ($isBatal ? 'tinggi' : 'selesai'));
        @endphp
        <article class="glass"
            style="border-radius: 12px; padding: 12px; border-left: 4px solid {{ $borderColor }};">
            <div style="display: flex; align-items: flex-start; gap: 12px;">
                <div style="flex: 0 0 56px; height: 56px; border-radius: 10px; overflow: hidden; background: #e5e7eb;">
                    @if($l->foto)
                    <img src="{{ \App\Services\SupabaseStorage::url($l->foto) }}" alt="Foto Laporan"
                        style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                    <div style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; font-size: 0.65rem; color: #6b7280; text-align: center;">No<br>Pic</div>
                    @endif
                </div>

                <div style="flex: 1; min-width: 0;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <h3 style="font-size: 0.92rem; margin: 0; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $l->jenis_laporan }}
                        </h3>
                        <span class="badge badge--{{ $badgeClass }}"
                            style="font-size: 0.65rem; padding: 2px 8px; flex-shrink: 0;">
                            {{ ucfirst($l->status) }}
                        </span>
                    </div>
                    <p style="font-size: 0.76rem; color: var(--muted); margin: 3px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        📍 {{ $l->alamat }}
                    </p>
                    <p style="font-size: 0.76rem; margin: 2px 0; color: var(--text); opacity: 0.85;">{{ $l->deskripsi }}</p>
                    <small style="font-size: 0.7rem; color: var(--muted);">Pelapor: <strong>{{ $l->user->name ?? 'Anonim' }}</strong></small>
                </div>
            </div>

            @if($l->alasan_penolakan)
            <p style="font-size: 0.74rem; color: #991B1B; background: #FEE2E2; padding: 6px 8px; border-radius: 6px; margin-top: 6px;">
                Alasan: {{ $l->alasan_penolakan }}
            </p>
            @endif

            @if(in_array($l->status, ['pending', 'diproses']))
            <details style="margin-top: 10px;">
                <summary class="btn btn-danger btn-sm" style="display:inline-flex; cursor:pointer; padding:7px 12px; font-size:0.76rem; border-radius:8px; list-style:none;">
                    Batalkan Laporan
                </summary>
                <form action="{{ route('dlh.batal', $l->id) }}" method="POST" style="margin-top:8px; display:flex; flex-direction:column; gap:6px;">
                    @csrf
                    <textarea name="alasan" rows="2" required minlength="3" placeholder="Wajib isi alasan pembatalan..."
                        style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid var(--line); font-size:0.8rem;"></textarea>
                    <button type="submit" class="btn btn-danger btn-sm" style="padding:7px 12px; font-size:0.76rem; border-radius:8px; align-self:flex-start;">Konfirmasi Batalkan</button>
                </form>
            </details>
            @endif

            @if($l->status == 'pending')
            <form action="{{ route('dlh.assign', $l->id) }}" method="POST"
                style="margin-top: 10px; padding-top: 10px; border-top: 1px solid var(--line); display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                @csrf
                <select name="supir_id" required style="flex: 1; min-width: 130px; padding: 7px 10px; border-radius: 8px; font-size: 0.8rem; border: 1px solid var(--line);">
                    <option value="">-- Pilih Supir --</option>
                    @foreach($supir as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                </select>
                <select name="armada_id" required style="flex: 1; min-width: 130px; padding: 7px 10px; border-radius: 8px; font-size: 0.8rem; border: 1px solid var(--line);">
                    <option value="">-- Pilih Armada --</option>
                    @foreach($armada as $a)
                    <option value="{{ $a->id }}">{{ $a->plat_nomor }} ({{ $a->jenis_kendaraan }})</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm" style="padding: 8px 14px; font-size: 0.78rem; border-radius: 8px; font-weight: 700;">Tugaskan</button>
            </form>
            @endif
        </article>
        @empty
        <div class="glass" style="text-align: center; padding: 32px 16px; border-radius: 12px; color: var(--muted);">
            Belum ada laporan warga.
        </div>
        @endforelse
    </div>
</main>
@endsection