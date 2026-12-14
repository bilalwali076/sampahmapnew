@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 16px 14px 100px; max-width: 820px; margin: 0 auto;">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
        <h1 class="page-head" style="margin: 0; font-size: 1.2rem;">Riwayat Rutin TPS</h1>
        <span style="font-size: 0.75rem; color: var(--muted); font-weight: 600;">{{ $riwayat->total() }} selesai</span>
    </div>

    <div style="display: flex; flex-direction: column; gap: 8px;">
        @forelse($riwayat as $r)
        <article class="glass"
            style="display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 12px; border-left: 4px solid #166534;">
            <div style="flex: 0 0 54px; height: 54px; border-radius: 10px; overflow: hidden; background: #e5e7eb;">
                @if($r->foto_bukti)
                <img src="{{ \App\Services\SupabaseStorage::url($r->foto_bukti) }}" alt="Bukti Rutin"
                    style="width: 100%; height: 100%; object-fit: cover;">
                @else
                <div style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; font-size: 0.65rem; color: #6b7280; text-align: center;">No<br>Pic</div>
                @endif
            </div>

            <div style="flex: 1; min-width: 0;">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                    <h3 style="font-size: 0.9rem; margin: 0; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        Tugas Rutin TPS
                    </h3>
                    <span style="background: #dcfce7; color: #166534; padding: 2px 8px; border-radius: 999px; font-size: 0.65rem; font-weight: 700; flex-shrink: 0;">Selesai</span>
                </div>
                <p style="font-size: 0.76rem; color: var(--muted); margin: 2px 0;">
                    Supir: <strong>{{ $r->supir->name ?? 'Supir' }}</strong>
                </p>
                <small style="font-size: 0.7rem; color: var(--muted);">
                    {{ \Carbon\Carbon::parse($r->tanggal_selesai)->format('d M Y') }}
                </small>
            </div>
        </article>
        @empty
        <div class="glass" style="text-align: center; padding: 32px 16px; border-radius: 12px; color: var(--muted);">
            Belum ada laporan rutin yang diselesaikan.
        </div>
        @endforelse
    </div>

    <div style="margin-top: 20px;">
        {{ $riwayat->links() }}
    </div>
</main>
@endsection
