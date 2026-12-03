@extends('layouts.app')

@section('content')
<main class="container page-wrap" style="padding: 40px 20px;">
    <div style="display: flex; gap: 20px; flex-wrap: wrap;">

        <!-- 🛠️ SIDEBAR KIRI -->
        <aside style="flex: 1; min-width: 250px; max-width: 300px;">
            <div class="glass" style="padding: 20px; border-radius: 12px;">
                <h3 style="margin-bottom: 15px; font-weight: bold; color: var(--em-ink);">Menu Cepat</h3>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="{{ route('beranda') }}" class="btn btn-ghost" style="text-align: left;">🏠 Beranda</a>
                    <a href="{{ route('peta') }}" class="btn btn-ghost" style="text-align: left;">🗺️ Peta Sampah</a>
                    <a href="{{ route('edukasi') }}" class="btn btn-ghost" style="text-align: left;">📚 Edukasi</a>
                    @auth
                    <a href="{{ route('riwayat') }}" class="btn btn-ghost" style="text-align: left;">📋 Riwayat Saya</a>
                    <hr style="border: 0; border-top: 1px solid var(--line); margin: 5px 0;">
                    <a href="#" class="btn btn-ghost" style="text-align: left;">👤 Profil Saya</a>
                    @endauth
                </div>
            </div>
        </aside>

        <!-- 📝 KONTEN UTAMA -->
        <div style="flex: 3; min-width: 300px;">
            <div class="glass" style="padding: 30px; border-radius: 12px;">
                <h1 class="page-head" style="margin-bottom: 20px;">ℹ️ Tentang SampahMap</h1>
                <p style="line-height: 1.8; color: var(--muted); margin-bottom: 20px;">
                    <strong>SampahMap Palembang</strong> adalah platform digital berbasis Progressive Web App (PWA) yang
                    dirancang untuk memfasilitasi masyarakat Kota Palembang dalam melaporkan penumpukan sampah secara
                    cepat dan transparan.
                </p>
                <p style="line-height: 1.8; color: var(--muted); margin-bottom: 20px;">
                    Melalui aplikasi ini, warga dapat menandai lokasi sampah di peta, mengunggah foto bukti, dan
                    memantau status penanganan oleh Dinas Lingkungan Hidup (DLH).
                </p>
                <h3 style="margin-top: 30px; margin-bottom: 15px;">👨‍💻 Tim Pengembang</h3>
                <ul style="list-style-type: none; padding: 0; line-height: 2; color: var(--muted);">
                    <li>Mahasiswa Semester 5 - PWA Project</li>
                    <li>Universitas / Politeknik di Palembang</li>
                </ul>
            </div>
        </div>

    </div>
</main>
@endsection