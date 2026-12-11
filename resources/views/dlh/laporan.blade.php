@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding-bottom: 100px;">
    <h1 class="page-head">Verifikasi Laporan Warga</h1>

    @if(session('success'))
    <div
        style="background: var(--em-soft); color: var(--em-ink); padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
    @endif

    <div class="report-grid">
        @foreach($laporan as $l)
        <article class="rcard glass">
            <div class="rcard-media">
                @if($l->foto)
                <img src="{{ \App\Services\SupabaseStorage::url($l->foto) }}" alt="Foto Laporan">
                @else
                <div class="rcard-empty">Tidak ada foto</div>
                @endif
                <div class="rcard-badges">
                    <span
                        class="badge badge--{{ $l->status == 'pending' ? 'menunggu' : ($l->status == 'diproses' ? 'diproses' : 'selesai') }}">
                        {{ ucfirst($l->status) }}
                    </span>
                </div>
            </div>
            <div class="rcard-body">
                <h3>{{ $l->jenis_laporan }}</h3>
                <p class="rcard-loc"><svg class="i">
                        <use href="#i-pin" />
                    </svg> {{ $l->alamat }}</p>
                <p style="font-size: 0.875rem; color: var(--muted);">{{ $l->deskripsi }}</p>

                <div class="rcard-foot">
                    <small>Pelapor: {{ $l->user->name ?? 'Anonim' }}</small>
                </div>

                @if($l->status == 'pending')
                <div style="margin-top: 15px; border-top: 1px solid var(--line); padding-top: 15px;">
                    <form action="{{ route('dlh.assign', $l->id) }}" method="POST">
                        @csrf
                        <div class="form-group mb-2">
                            <select name="supir_id" required style="width: 100%; padding: 8px; border-radius: 8px;">
                                <option value="">-- Pilih Supir --</option>
                                @foreach($supir as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <select name="armada_id" required style="width: 100%; padding: 8px; border-radius: 8px;">
                                <option value="">-- Pilih Armada --</option>
                                @foreach($armada as $a)
                                <option value="{{ $a->id }}">{{ $a->plat_nomor }} ({{ $a->jenis_kendaraan }})</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Tugaskan Supir</button>
                    </form>
                </div>
                @endif
            </div>
        </article>
        @endforeach
    </div>
</main>
@endsection