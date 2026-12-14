@extends('layouts.app')

@section('content')
<section class="hero container" id="beranda" aria-labelledby="heroTitle">
    <div class="hero-copy">
        <h1 id="heroTitle" class="rise" style="--d:0ms">Kelola Sampah, Wujudkan Lingkungan Bersih</h1>
        <p class="hero-lead rise" style="--d:90ms">
            Temukan TPS dan bank sampah terdekat di Palembang, lihat rute ke sana,
            dan laporkan tumpukan sampah liar langsung dari ponsel Anda.
        </p>

        <form class="hero-search glass rise" style="--d:180ms" id="heroSearch" role="search">
            <svg class="i" aria-hidden="true">
                <use href="#i-search" />
            </svg>
            <input type="search" id="heroSearchInput" placeholder="Cari TPS, pasar, atau nama jalan" autocomplete="off"
                aria-label="Cari lokasi TPS atau nama jalan">
            <button type="submit" class="btn btn-primary btn-sm">Cari di peta</button>
        </form>

        <div class="hero-actions rise" style="--d:260ms">
            <a class="btn btn-ghost hide-mobile" href="/lapor"><svg class="i" aria-hidden="true">
                    <use href="#i-clipboard" />
                </svg> Laporkan sampah liar</a>
            <a class="btn btn-glass" href="{{ route('edukasi') }}">Pelajari cara memilah <svg class="i arrow"
                    aria-hidden="true">
                    <use href="#i-arrow" />
                </svg></a>
        </div>

        <dl class="hero-stats glass rise" style="--d:340ms">
            <div class="stat">
                <dd class="stat-num" id="statLokasi">0</dd>
                <dt>Lokasi terdata</dt>
            </div>
            <div class="stat">
                <dd class="stat-num" id="statAktif">&mdash;</dd>
                <dt>Laporan aktif</dt>
            </div>
            <div class="stat">
                <dd class="stat-num" id="statKontributor">&mdash;</dd>
                <dt>Kontributor</dt>
            </div>
        </dl>
    </div>

    <div class="hero-visual rise" style="--d:200ms">
        <div class="preview glass">
            <div id="previewMap" class="preview-map" role="img"
                aria-label="Pratinjau peta sebaran TPS dan bank sampah di Palembang"></div>
            <div class="preview-card glass">
                <div>
                    <strong><span data-total-lokasi>0</span> titik pengelolaan sampah</strong>
                    <span>TPS, TPA, TPST, dan bank sampah</span>
                </div>
                <a class="btn btn-primary btn-sm" href="{{ route('peta') }}">Buka peta <svg class="i arrow"
                        aria-hidden="true">
                        <use href="#i-arrow" />
                    </svg></a>
            </div>
        </div>
    </div>
</section>

<section class="container quick-section" aria-label="Menu utama" style="padding-bottom: 90px;">
    <div class="glass" style="border-radius: 16px; padding: 14px 10px; margin-bottom: 14px;">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px 6px; text-align: center;">
            <a href="{{ route('peta') }}" style="display:flex;flex-direction:column;align-items:center;gap:6px;text-decoration:none;color:inherit;padding:6px 2px;">
                <span style="width:44px;height:44px;border-radius:14px;background:#dcfce7;color:#15803d;display:flex;align-items:center;justify-content:center;"><svg class="i" style="width:20px;height:20px;"><use href="#i-map" /></svg></span>
                <span style="font-size:0.74rem;font-weight:700;">Peta TPS</span>
            </a>
            <a href="{{ route('lapor') }}" style="display:flex;flex-direction:column;align-items:center;gap:6px;text-decoration:none;color:inherit;padding:6px 2px;">
                <span style="width:44px;height:44px;border-radius:14px;background:#fef3c7;color:#b45309;display:flex;align-items:center;justify-content:center;"><svg class="i" style="width:20px;height:20px;"><use href="#i-plus" /></svg></span>
                <span style="font-size:0.74rem;font-weight:700;">Lapor</span>
            </a>
            <a href="{{ route('edukasi') }}" style="display:flex;flex-direction:column;align-items:center;gap:6px;text-decoration:none;color:inherit;padding:6px 2px;">
                <span style="width:44px;height:44px;border-radius:14px;background:#dbeafe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;"><svg class="i" style="width:20px;height:20px;"><use href="#i-book" /></svg></span>
                <span style="font-size:0.74rem;font-weight:700;">Edukasi</span>
            </a>
            <a href="{{ route('tentang') }}" style="display:flex;flex-direction:column;align-items:center;gap:6px;text-decoration:none;color:inherit;padding:6px 2px;">
                <span style="width:44px;height:44px;border-radius:14px;background:#f3e8ff;color:#7e22ce;display:flex;align-items:center;justify-content:center;"><svg class="i" style="width:20px;height:20px;"><use href="#i-info" /></svg></span>
                <span style="font-size:0.74rem;font-weight:700;">Tentang</span>
            </a>
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 8px;">
        <a class="glass" href="{{ route('peta') }}" style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:12px;text-decoration:none;color:inherit;">
            <span style="width:38px;height:38px;border-radius:10px;background:#dcfce7;color:#15803d;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="i" style="width:18px;height:18px;"><use href="#i-map" /></svg></span>
            <div style="flex:1;min-width:0;">
                <div style="font-weight:700;font-size:0.9rem;">Peta TPS & Bank Sampah</div>
                <div style="font-size:0.75rem;color:var(--muted);">Cari lokasi terdekat, lacak posisi Anda, dan buka rute.</div>
            </div>
            <span style="color:var(--muted);font-size:1.1rem;">›</span>
        </a>
        <a class="glass" href="{{ route('edukasi') }}" style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:12px;text-decoration:none;color:inherit;">
            <span style="width:38px;height:38px;border-radius:10px;background:#dbeafe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="i" style="width:18px;height:18px;"><use href="#i-book" /></svg></span>
            <div style="flex:1;min-width:0;">
                <div style="font-weight:700;font-size:0.9rem;">Edukasi Memilah Sampah</div>
                <div style="font-size:0.75rem;color:var(--muted);">Kenali sampah organik, anorganik, dan B3 dari rumah.</div>
            </div>
            <span style="color:var(--muted);font-size:1.1rem;">›</span>
        </a>
    </div>
</section>
@endsection

@push('js')
<script>
const tpsLocations = @json($tps);
</script>
<script src="{{ asset('js/home.js') }}"></script>
@endpush