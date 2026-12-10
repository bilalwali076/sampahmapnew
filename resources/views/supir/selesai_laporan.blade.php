@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 40px 20px;">
    <div class="glass"
        style="max-width: 500px; margin: 0 auto; padding: 30px; border-radius: 12px; background: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h2 style="margin-bottom: 10px; font-size: 1.5rem; font-weight: bold;">Selesaikan Tugas</h2>
        <p style="color: #6b7280; margin-bottom: 20px;">
            Anda telah sampai di lokasi. Wajib upload foto bukti sampah untuk menyelesaikan tugas ini.
        </p>

        @if($penugasan->laporan)
        <div style="background: #f3f4f6; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
            <strong>Laporan:</strong> {{ $penugasan->laporan->jenis_laporan }} <br>
            <strong>Alamat:</strong> {{ $penugasan->laporan->alamat }}
        </div>
        @endif

        <form action="{{ route('supir.selesai_laporan', $penugasan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px;">Upload Foto Bukti</label>
                <input type="file" name="foto_bukti" accept="image/*" required
                    style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
            </div>

            <button type="submit" class="btn btn-primary"
                style="width: 100%; padding: 12px; font-weight: bold; background: #166534; color: white; border: none; border-radius: 6px; cursor: pointer;">
                ✅ Upload & Selesaikan
            </button>

            <a href="{{ route('supir.tugas_laporan') }}"
                style="display: block; text-align: center; margin-top: 15px; color: #6b7280; text-decoration: none;">Batal</a>
        </form>
    </div>
</main>
@endsection