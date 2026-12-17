@extends('layouts.app')

@section('content')
<main class="container page-wrap" id="beranda" style="padding: 14px 14px 100px; max-width: 760px; margin: 0 auto;">

    @php
        $slides = (isset($berita) && is_array($berita) && count($berita) > 0)
            ? array_slice($berita, 0, 3)
            : [];
        $defaultImg = asset('images/news-psel.svg');
    @endphp

    <!-- Carousel Berita Terkini Persampahan Palembang -->
    <div class="sm-news-card" id="smNewsCarousel" aria-label="Berita terkini persampahan Palembang">
        <div class="sm-news-top">
            <span class="sm-news-badge">📰 Info Terkini</span>
            <span class="sm-news-loc">Palembang</span>
        </div>

        <div class="sm-news-viewport">
            <div class="sm-news-track" id="smNewsTrack">
                @forelse($slides as $i => $b)
                <a class="sm-news-slide" href="{{ $b['link'] ?? '#' }}" target="_blank" rel="noopener noreferrer">
                    <div class="sm-news-content">
                        <div class="sm-news-text">
                            <div class="sm-news-title">{{ $b['judul'] ?? 'Info persampahan Palembang' }}</div>
                            <div class="sm-news-desc">{{ $b['ringkasan'] ?? 'Berita terbaru pengelolaan sampah Palembang' }}</div>
                        </div>
                        <div class="sm-news-thumb">
                            <img src="{{ !empty($b['gambar']) ? $b['gambar'] : $defaultImg }}" alt="Gambar berita"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='{{ $defaultImg }}';">
                        </div>
                    </div>
                </a>
                @empty
                <div class="sm-news-slide">
                    <div class="sm-news-content">
                        <div class="sm-news-text">
                            <div class="sm-news-title">Info persampahan Kota Palembang</div>
                            <div class="sm-news-desc">Belum ada berita terbaru saat ini.</div>
                        </div>
                        <div class="sm-news-thumb">
                            <img src="{{ $defaultImg }}" alt="Info Palembang">
                        </div>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        <div class="sm-news-bottom">
            <div class="sm-news-dots" id="smNewsDots" role="tablist" aria-label="Pilih berita">
                @foreach($slides as $i => $b)
                <button type="button" class="sm-news-dot {{ $i === 0 ? 'is-active' : '' }}" data-slide="{{ $i }}" aria-label="Berita {{ $i + 1 }}"></button>
                @endforeach
            </div>

            <div class="sm-news-user">
                @auth
                    <h1 id="heroTitle" style="font-size:0.7rem;font-weight:700;margin:0;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:150px;">Halo, {{ auth()->user()->name }}</h1>
                @else
                    <a id="heroTitle" href="{{ route('login') }}" style="font-size:0.7rem;font-weight:700;color:#fff;text-decoration:none;">Masuk →</a>
                @endauth
            </div>
        </div>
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

@push('css')
<style>
.sm-news-card{
    position:relative;
    background:linear-gradient(135deg,#064E3B 0%,#059669 100%);
    color:#fff;
    border-radius:16px;
    padding:14px 16px 12px;
    margin-bottom:12px;
    box-shadow:0 6px 18px rgba(5,150,105,.22);
    overflow:hidden;
    touch-action:pan-y;
    user-select:none;
}
.sm-news-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:8px;
}
.sm-news-badge{
    font-size:.64rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.5px;
    background:rgba(255,255,255,.18);
    padding:3px 9px;
    border-radius:999px;
}
.sm-news-loc{
    font-size:.68rem;
    font-weight:600;
    opacity:.85;
}
.sm-news-viewport{
    overflow:hidden;
    width:100%;
}
.sm-news-track{
    display:flex;
    transition:transform .45s cubic-bezier(.2,.8,.2,1);
    will-change:transform;
}
.sm-news-slide{
    min-width:100%;
    box-sizing:border-box;
    display:block;
    color:#fff;
    text-decoration:none;
    padding-right:2px;
}
.sm-news-content{
    display:flex;
    align-items:center;
    gap:12px;
}
.sm-news-text{
    flex:1;
    min-width:0;
}
.sm-news-title{
    font-size:.95rem;
    font-weight:800;
    line-height:1.3;
    color:#fff;
    display:-webkit-box;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
    overflow:hidden;
    min-height:2.5em;
}
.sm-news-desc{
    font-size:.73rem;
    opacity:.88;
    margin-top:4px;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}
.sm-news-thumb{
    flex:0 0 78px;
    width:78px;
    height:78px;
    border-radius:12px;
    overflow:hidden;
    background:rgba(255,255,255,.14);
    border:2px solid rgba(255,255,255,.28);
    box-shadow:0 4px 12px rgba(0,0,0,.18);
}
.sm-news-thumb img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}
.sm-news-bottom{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:10px;
    gap:8px;
}
.sm-news-dots{
    display:flex;
    align-items:center;
    gap:6px;
}
.sm-news-dot{
    width:7px;
    height:7px;
    border-radius:50%;
    border:0;
    padding:0;
    background:rgba(255,255,255,.4);
    cursor:pointer;
    transition:all .25s ease;
}
.sm-news-dot.is-active{
    background:#fde68a;
    width:18px;
    border-radius:999px;
}
.sm-news-user{
    font-size:.7rem;
    font-weight:700;
    opacity:.92;
    min-width:0;
    text-align:right;
}
</style>
@endpush

@push('js')
<script>
const tpsLocations = @json($tps);
</script>
<script src="{{ asset('js/home.js') }}"></script>
<script>
(function () {
    const root = document.getElementById('smNewsCarousel');
    if (!root) return;

    const track = document.getElementById('smNewsTrack');
    const slides = track ? Array.from(track.children) : [];
    const dots = Array.from(root.querySelectorAll('.sm-news-dot'));
    if (!track || slides.length <= 1) return;

    let index = 0;
    let timer = null;
    let startX = 0, startY = 0;
    let moved = false;
    let dragging = false;

    function go(i) {
        index = (i + slides.length) % slides.length;
        track.style.transform = 'translateX(-' + (index * 100) + '%)';
        dots.forEach((d, k) => d.classList.toggle('is-active', k === index));
    }

    function start() {
        stop();
        timer = setInterval(() => go(index + 1), 5000);
    }

    function stop() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    dots.forEach((d, i) => {
        d.addEventListener('click', () => {
            go(i);
            start();
        });
    });

    const vp = track.parentElement;

    vp.addEventListener('touchstart', (e) => {
        const t = e.touches[0];
        startX = t.clientX;
        startY = t.clientY;
        moved = false;
        dragging = true;
        stop();
    }, { passive: true });

    vp.addEventListener('touchmove', (e) => {
        if (!dragging) return;
        const t = e.touches[0];
        if (Math.abs(t.clientX - startX) > 10) {
            moved = true;
        }
    }, { passive: true });

    vp.addEventListener('touchend', (e) => {
        if (!dragging) return;
        dragging = false;

        const t = e.changedTouches[0];
        const dx = t.clientX - startX;
        const dy = t.clientY - startY;

        if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
            go(index + (dx < 0 ? 1 : -1));
        }

        start();
    }, { passive: true });

    slides.forEach((slide) => {
        slide.addEventListener('click', (e) => {
            if (moved) {
                e.preventDefault();
                moved = false;
            }
        });
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) stop();
        else start();
    });

    start();
})();
</script>
@endpush