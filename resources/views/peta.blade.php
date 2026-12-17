@extends('layouts.app')

@section('body_class', 'page-peta')

@section('content')
<section class="container map-page" aria-labelledby="mapTitle">
    <div class="map-page-head">
        <h1 id="mapTitle">Peta pengelolaan sampah</h1>
        <div class="chips" id="layerChips" role="group" aria-label="Filter penanda peta">
            <button type="button" class="chip" data-layer="tps" aria-pressed="true" style="--c:#166534"><span
                    class="dot"></span>TPS<span class="count" data-count>0</span></button>
            <button type="button" class="chip" data-layer="tpa" aria-pressed="true" style="--c:#0284c7"><span
                    class="dot"></span>TPA<span class="count" data-count>0</span></button>
            <button type="button" class="chip" data-layer="tpst" aria-pressed="true" style="--c:#92400E"><span
                    class="dot"></span>TPST<span class="count" data-count>0</span></button>
            <button type="button" class="chip" data-layer="banksampah" aria-pressed="true" style="--c:#4D7C0F"><span
                    class="dot"></span>Bank Sampah<span class="count" data-count>0</span></button>
        </div>

        <!-- Tombol buka/tutup pencarian TPS tepat di bawah chip TPS/TPA/TPST -->
        <div style="width: 100%; display: flex; flex-direction: column; gap: 8px; margin-top: 6px;">
            <button type="button" id="toggleMapSearch" class="glass" aria-expanded="false"
                style="align-self: flex-start; display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 999px; font-size: 0.78rem; font-weight: 700; color: var(--text); cursor: pointer;">
                <svg class="i" style="width: 14px; height: 14px; color: #059669;" aria-hidden="true">
                    <use href="#i-search" />
                </svg>
                <span>Cari TPS</span>
            </button>

            <div class="map-search glass" id="mapSearchBox"
                style="display: none; position: relative; top: auto; left: auto; right: auto; width: 100%; z-index: 650;">
                <svg class="i" aria-hidden="true">
                    <use href="#i-search" />
                </svg>
                <input type="text" id="searchLocation" placeholder="Cari TPS, pasar, atau nama jalan..."
                    autocomplete="off" aria-label="Cari lokasi TPS atau nama jalan">
                <button type="button" id="searchButton" class="btn btn-primary btn-sm">Cari</button>
                <button type="button" id="closeMapSearch" class="btn btn-ghost btn-sm" aria-label="Tutup pencarian"
                    style="padding: 6px 9px;">✕</button>
                <div id="searchResults" class="search-results" aria-live="polite"></div>
            </div>
        </div>
    </div>

    <div class="map-layout">
        <div class="map-container">

            <div id="map" role="application" aria-label="Peta lokasi TPS, TPA, dan bank sampah di Kota Palembang"></div>

            <div class="map-controls">
                <button type="button" id="nearestToggle" class="map-btn map-nearest-btn glass"
                    aria-label="Cari TPS terdekat" aria-expanded="false" aria-controls="nearestSection"><svg class="i"
                        aria-hidden="true">
                        <use href="#i-pin" />
                    </svg></button>
                <button type="button" class="map-btn map-theme-btn glass theme-toggle" data-theme-toggle
                    aria-label="Ganti ke mode gelap" aria-pressed="false"><svg class="i i-moon" aria-hidden="true">
                        <use href="#i-moon" />
                    </svg><svg class="i i-sun" aria-hidden="true">
                        <use href="#i-sun" />
                    </svg></button>
                <button type="button" id="zoomInButton" class="map-btn glass" aria-label="Perbesar peta"><svg class="i"
                        aria-hidden="true">
                        <use href="#i-plus" />
                    </svg></button>
                <button type="button" id="zoomOutButton" class="map-btn glass" aria-label="Perkecil peta"><svg class="i"
                        aria-hidden="true">
                        <use href="#i-minus" />
                    </svg></button>
                <button type="button" id="myLocationButton" class="map-btn map-location-control glass"
                    aria-label="Tampilkan lokasi saya"><svg class="i" aria-hidden="true">
                        <use href="#i-locate" />
                    </svg></button>
            </div>
        </div>

        <aside class="map-side" aria-label="TPS terdekat dan rute">
            <section id="nearestSection" class="nearest-section glass" aria-labelledby="nearestTitle">
                <div class="side-title">
                    <span class="side-ico"><svg class="i" aria-hidden="true">
                            <use href="#i-target" />
                        </svg></span>
                    <h2 id="nearestTitle">TPS terdekat dari saya</h2>
                    <button type="button" id="nearestClose" class="icon-btn nearest-close" aria-label="Tutup"><svg
                            class="i" aria-hidden="true">
                            <use href="#i-x" />
                        </svg></button>
                </div>
                <p id="nearestMessage">Aktifkan lokasi untuk melihat 5 TPS terdekat dari posisi Anda.</p>
                <button type="button" id="findNearestButton" class="btn btn-primary btn-block"><svg class="i"
                        aria-hidden="true">
                        <use href="#i-locate" />
                    </svg> Cari TPS terdekat</button>
                <div id="nearestList" class="nearest-list" aria-live="polite"></div>
            </section>
        </aside>
    </div>
</section>
@endsection

@push('js')
<script>
const tpsLocations = @json($tps);
window.API_AKHIRI = "{{ route('api.akhiri') }}";

window.SM_ROLE = @json(auth() - > user() ? - > role);
window.API_MONITORING = "{{ route('api.monitoring') }}";
window.SUPIR_TPS_IDS = @json($supirTpsIds ?? []);
window.SUPIR_LAPORAN = @json($supirLaporan ?? []);

document.addEventListener("DOMContentLoaded", function() {
    const toggleBtn = document.getElementById("toggleMapSearch");
    const closeBtn = document.getElementById("closeMapSearch");
    const box = document.getElementById("mapSearchBox");
    const input = document.getElementById("searchLocation");
    if (!toggleBtn || !box) return;

    function setSearchOpen(open) {
        box.style.display = open ? "flex" : "none";
        toggleBtn.setAttribute("aria-expanded", String(open));
        const head = box.closest(".map-page-head");
        if (head) head.classList.toggle("search-open", open);

        if (!open) {
            const res = box.querySelector("#searchResults");
            if (res) {
                res.classList.remove("show");
                res.replaceChildren();
            }
        }

        if (open && input) input.focus();
    }

    toggleBtn.addEventListener("click", function() {
        setSearchOpen(box.style.display === "none");
    });
    if (closeBtn) {
        closeBtn.addEventListener("click", function() {
            setSearchOpen(false);
        });
    }
});
</script>
<script src="{{ asset('js/map.js') }}"></script>
@endpush