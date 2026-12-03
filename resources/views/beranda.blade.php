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

<section class="container quick-section" aria-label="Menu utama">
    <div class="quick-grid">
        <a class="quick-card glass" href="{{ route('peta') }}">
            <span class="side-ico"><svg class="i" aria-hidden="true">
                    <use href="#i-map" />
                </svg></span>
            <h2>Peta TPS dan bank sampah</h2>
            <p>Cari lokasi terdekat, lacak posisi Anda, dan buka rute langsung dari peta.</p>
            <span class="go-link">Buka peta <svg class="i arrow" aria-hidden="true">
                    <use href="#i-arrow" />
                </svg></span>
        </a>
        <a class="quick-card glass" href="{{ route('edukasi') }}">
            <span class="side-ico"><svg class="i" aria-hidden="true">
                    <use href="#i-book" />
                </svg></span>
            <h2>Edukasi memilah sampah</h2>
            <p>Kenali sampah organik, anorganik, dan B3 serta cara menanganinya dari rumah.</p>
            <span class="go-link">Pelajari <svg class="i arrow" aria-hidden="true">
                    <use href="#i-arrow" />
                </svg></span>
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