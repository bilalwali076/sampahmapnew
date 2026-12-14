@extends('layouts.app')

@section('content')
<main class="container page-wrap" id="beranda" style="padding: 14px 14px 100px; max-width: 760px; margin: 0 auto;">

    <!-- Slim Emerald Banner (Seragam dengan Dashboard, bersih sebelum & sesudah login) -->
    <div style="background: linear-gradient(135deg, #064E3B 0%, #059669 100%); color: #fff; border-radius: 16px; padding: 16px 18px; margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between; gap: 12px; box-shadow: 0 6px 18px rgba(5,150,105,0.22);">
        <div style="min-width: 0;">
            <div style="font-size: 0.7rem; opacity: 0.85; text-transform: uppercase; letter-spacing: 0.6px; font-weight: 700;">
                @auth
                    {{ auth()->user()->role === 'dlh' ? 'Panel Admin DLH' : (auth()->user()->role === 'supir' ? 'Panel Supir Armada' : 'Warga Palembang') }}
                @else
                    Kota Palembang
                @endauth
            </div>
            <h1 id="heroTitle" style="font-size: 1.15rem; font-weight: 800; margin: 2px 0 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #fff;">
                @auth
                    Halo, {{ auth()->user()->name }}
                @else
                    SampahMap Palembang
                @endauth
            </h1>
        </div>
        @auth
            <span style="background: rgba(255,255,255,0.18); padding: 5px 11px; border-radius: 999px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; flex-shrink: 0;">
                {{ auth()->user()->role }}
            </span>
        @else
            <a href="{{ route('login') }}" style="background: rgba(255,255,255,0.22); color: #fff; padding: 6px 14px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; text-decoration: none; flex-shrink: 0;">
                Masuk
            </a>
        @endauth
    </div>

    <!-- Compact Search Bar -->
    <form class="glass" id="heroSearch" role="search"
        style="display: flex; align-items: center; gap: 8px; padding: 6px 8px 6px 12px; border-radius: 14px; margin-bottom: 12px;">
        <svg class="i" aria-hidden="true" style="width: 18px; height: 18px; color: var(--muted); flex-shrink: 0;">
            <use href="#i-search" />
        </svg>
        <input type="search" id="heroSearchInput" placeholder="Cari TPS, pasar, atau nama jalan..." autocomplete="off"
            aria-label="Cari lokasi TPS atau nama jalan"
            style="flex: 1; border: none; background: transparent; outline: none; font-size: 0.85rem; min-width: 0; color: var(--text);">
        <button type="submit" class="btn btn-primary btn-sm" style="padding: 7px 12px; border-radius: 10px; font-size: 0.76rem; font-weight: 700; flex-shrink: 0;">Cari</button>
    </form>

    <!-- 1 Bar Statistik 3 Kolom Sejajar -->
    <div class="glass" style="display: grid; grid-template-columns: repeat(3, 1fr); border-radius: 14px; padding: 11px 6px; margin-bottom: 12px; text-align: center;">
        <div style="border-right: 1px solid var(--line); padding: 2px 6px;">
            <div id="statLokasi" style="font-size: 1.25rem; font-weight: 800; color: #166534; line-height: 1.1;">0</div>
            <div style="font-size: 0.68rem; color: var(--muted); margin-top: 3px; font-weight: 600;">Lokasi TPS</div>
        </div>
        <div style="border-right: 1px solid var(--line); padding: 2px 6px;">
            <div id="statAktif" style="font-size: 1.25rem; font-weight: 800; color: #d97706; line-height: 1.1;">&mdash;</div>
            <div style="font-size: 0.68rem; color: var(--muted); margin-top: 3px; font-weight: 600;">Laporan Aktif</div>
        </div>
        <div style="padding: 2px 6px;">
            <div id="statKontributor" style="font-size: 1.25rem; font-weight: 800; color: #2563eb; line-height: 1.1;">&mdash;</div>
            <div style="font-size: 0.68rem; color: var(--muted); margin-top: 3px; font-weight: 600;">Kontributor</div>
        </div>
    </div>

    <!-- Compact 4-Column Icon Grid -->
    <div class="glass" style="border-radius: 16px; padding: 12px 8px; margin-bottom: 12px;">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px 4px; text-align: center;">
            <a href="{{ route('peta') }}" style="display:flex;flex-direction:column;align-items:center;gap:5px;text-decoration:none;color:inherit;padding:4px 2px;">
                <span style="width:44px;height:44px;border-radius:14px;background:#dcfce7;color:#15803d;display:flex;align-items:center;justify-content:center;"><svg class="i" style="width:20px;height:20px;"><use href="#i-map" /></svg></span>
                <span style="font-size:0.72rem;font-weight:700;">Peta TPS</span>
            </a>
            <a href="{{ route('lapor') }}" style="display:flex;flex-direction:column;align-items:center;gap:5px;text-decoration:none;color:inherit;padding:4px 2px;">
                <span style="width:44px;height:44px;border-radius:14px;background:#fef3c7;color:#b45309;display:flex;align-items:center;justify-content:center;"><svg class="i" style="width:20px;height:20px;"><use href="#i-plus" /></svg></span>
                <span style="font-size:0.72rem;font-weight:700;">Lapor</span>
            </a>
            <a href="{{ route('edukasi') }}" style="display:flex;flex-direction:column;align-items:center;gap:5px;text-decoration:none;color:inherit;padding:4px 2px;">
                <span style="width:44px;height:44px;border-radius:14px;background:#dbeafe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;"><svg class="i" style="width:20px;height:20px;"><use href="#i-book" /></svg></span>
                <span style="font-size:0.72rem;font-weight:700;">Edukasi</span>
            </a>
            @auth
            <a href="{{ route('riwayat') }}" style="display:flex;flex-direction:column;align-items:center;gap:5px;text-decoration:none;color:inherit;padding:4px 2px;">
                <span style="width:44px;height:44px;border-radius:14px;background:#f3e8ff;color:#7e22ce;display:flex;align-items:center;justify-content:center;"><svg class="i" style="width:20px;height:20px;"><use href="#i-list" /></svg></span>
                <span style="font-size:0.72rem;font-weight:700;">Riwayat</span>
            </a>
            @else
            <a href="{{ route('tentang') }}" style="display:flex;flex-direction:column;align-items:center;gap:5px;text-decoration:none;color:inherit;padding:4px 2px;">
                <span style="width:44px;height:44px;border-radius:14px;background:#f3e8ff;color:#7e22ce;display:flex;align-items:center;justify-content:center;"><svg class="i" style="width:20px;height:20px;"><use href="#i-info" /></svg></span>
                <span style="font-size:0.72rem;font-weight:700;">Tentang</span>
            </a>
            @endauth
        </div>
    </div>

    <!-- Compact Preview Map -->
    <div class="glass" style="border-radius: 16px; overflow: hidden; margin-bottom: 12px;">
        <div id="previewMap" style="height: 190px; width: 100%;" role="img"
            aria-label="Pratinjau peta sebaran TPS dan bank sampah di Palembang"></div>
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 14px;">
            <div style="min-width: 0;">
                <div style="font-size: 0.85rem; font-weight: 700;"><span data-total-lokasi>0</span> titik pengelolaan sampah</div>
                <div style="font-size: 0.72rem; color: var(--muted);">TPS, TPA, TPST & bank sampah Palembang</div>
            </div>
            <a class="btn btn-primary btn-sm" href="{{ route('peta') }}" style="padding: 7px 12px; border-radius: 10px; font-size: 0.75rem; font-weight: 700; flex-shrink: 0; text-decoration: none;">Buka Peta</a>
        </div>
    </div>

    <!-- Slim Action Rows -->
    <div style="display: flex; flex-direction: column; gap: 8px;">
        <a class="glass" href="{{ route('edukasi') }}" style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:12px;text-decoration:none;color:inherit;">
            <span style="width:38px;height:38px;border-radius:10px;background:#dbeafe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="i" style="width:18px;height:18px;"><use href="#i-book" /></svg></span>
            <div style="flex:1;min-width:0;">
                <div style="font-weight:700;font-size:0.88rem;">Edukasi Memilah Sampah</div>
                <div style="font-size:0.74rem;color:var(--muted);">Kenali sampah organik, anorganik, dan B3 dari rumah</div>
            </div>
            <span style="color:var(--muted);font-size:1.1rem;">›</span>
        </a>
        <a class="glass" href="{{ route('tentang') }}" style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:12px;text-decoration:none;color:inherit;">
            <span style="width:38px;height:38px;border-radius:10px;background:#f3e8ff;color:#7e22ce;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="i" style="width:18px;height:18px;"><use href="#i-info" /></svg></span>
            <div style="flex:1;min-width:0;">
                <div style="font-weight:700;font-size:0.88rem;">Tentang SampahMap</div>
                <div style="font-size:0.74rem;color:var(--muted);">Informasi layanan kebersihan Kota Palembang</div>
            </div>
            <span style="color:var(--muted);font-size:1.1rem;">›</span>
        </a>
    </div>
</main>
@endsection

@push('js')
<script>
const tpsLocations = @json($tps);
</script>
<script src="{{ asset('js/home.js') }}"></script>
@endpush
