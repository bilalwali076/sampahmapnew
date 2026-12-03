@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 40px 20px; min-height: 80vh;">
    <h1 class="page-head" style="margin-bottom: 30px;">📚 Pusat Edukasi Sampah</h1>

    <div class="report-grid">
        <article class="rcard glass" style="padding: 20px; border-top: 4px solid #166534;">
            <h3>♻️ Pahami 3R: Reduce, Reuse, Recycle</h3>
            <p style="color: var(--muted); margin-top: 10px; line-height: 1.6;">
                <strong>Reduce:</strong> Kurangi sampah dari sumbernya (bawa tas belanja sendiri).<br>
                <strong>Reuse:</strong> Gunakan kembali barang yang masih layak pakai.<br>
                <strong>Recycle:</strong> Daur ulang sampah anorganik menjadi barang baru.
            </p>
        </article>

        <article class="rcard glass" style="padding: 20px; border-top: 4px solid #166534;">
            <h3>🗑️ Pilah Sampah dari Rumah</h3>
            <p style="color: var(--muted); margin-top: 10px; line-height: 1.6;">
                Pisahkan sampah organik (sisa makanan, daun, kayu) dan anorganik (plastik, kertas, kaleng) ke dalam
                tempat sampah yang berbeda. Ini akan memudahkan proses daur ulang di TPS.
            </p>
        </article>

        <article class="rcard glass" style="padding: 20px; border-top: 4px solid #166534;">
            <h3>🚫 Bahaya Plastik Sekali Pakai</h3>
            <p style="color: var(--muted); margin-top: 10px; line-height: 1.6;">
                Sampah plastik membutuhkan waktu ratusan tahun untuk terurai. Hindari penggunaan sedotan plastik dan
                kantong plastik sekali pakai. Beralihlah ke alternatif yang lebih ramah lingkungan.
            </p>
        </article>
    </div>
</main>
@endsection