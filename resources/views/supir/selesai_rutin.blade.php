@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 40px 20px; max-width: 600px; min-height: 80vh;">
    <div class="glass" style="padding: 30px; border-radius: 12px; text-align: center;">

        <div style="font-size: 4rem; margin-bottom: 15px;">📸</div>
        <h1 class="page-head" style="font-size: 1.5rem; margin-bottom: 10px; color: var(--em-ink);">
            Selesaikan Tugas Rutin
        </h1>
        <p style="color: var(--muted); margin-bottom: 30px;">
            Anda telah sampai di <strong>{{ $tps->nama }}</strong>.<br>
            Silakan upload foto bukti sampah telah diangkut dengan bersih.
        </p>

        <form action="{{ route('supir.selesai_rutin', $tps->id) }}" method="POST" enctype="multipart/form-data"
            style="text-align: left;">
            @csrf

            <div style="margin-bottom: 25px;">
                <label style="font-weight: bold; display: block; margin-bottom: 8px;">Foto Bukti (Wajib)</label>
                <input type="file" name="foto_bukti" accept="image/*" required
                    style="width: 100%; padding: 15px; border: 2px dashed #166534; border-radius: 8px; background: #F0FDF4; color: var(--em-ink); cursor: pointer;">
                @error('foto_bukti')
                <span style="color: red; font-size: 0.875rem; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-block"
                style="padding: 15px; font-size: 1.1rem; font-weight: bold; background-color: #166534; border-color: #166534; border-radius: 8px;">
                ✅ Kirim & Selesaikan Tugas
            </button>
        </form>

        <div style="margin-top: 20px;">
            <a href="{{ route('supir.tugas_rutin') }}"
                style="color: var(--muted); text-decoration: underline; font-size: 0.9rem;">
                Kembali ke Tugas Rutin
            </a>
        </div>

    </div>
</main>
@endsection