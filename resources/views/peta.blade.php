@extends('layouts.app')

@section('body_class', 'page-peta')

@section('content')
<section class="container map-page" aria-labelledby="mapTitle">
    <div class="map-page-head">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; width: 100%; flex-wrap: wrap;">
            <h1 id="mapTitle" style="margin: 0;">Peta pengelolaan sampah</h1>
            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                <select id="filterKecamatan" aria-label="Filter kecamatan TPS"
                    style="padding: 7px 10px; border-radius: 10px; font-size: 0.8rem; font-weight: 600; min-width: 155px;">
                    <option value="">Semua Kecamatan</option>
                    @foreach(($kecamatanList ?? []) as $kec)
                    <option value="{{ $kec }}">{{ $kec }}</option>
                    @endforeach
                </select>
                <button type="button" id="quickNearestBtn" class="btn btn-primary btn-sm"
                    style="padding: 7px 12px; font-size: 0.78rem; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;">
                    <svg class="i" style="width: 15px; height: 15px;" aria-hidden="true"><use href="#i-locate" /></svg>
                    TPS Terdekat
                </button>
            </div>
        </div>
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
    </div>

    <div class="map-layout">
        <div class="map-container">
            <div class="map-search glass">
                <svg class="i" aria-hidden="true">
                    <use href="#i-search" />
                </svg>
                <input type="text" id="searchLocation" placeholder="Cari TPS, pasar, atau nama jalan..."
                    autocomplete="off" aria-label="Cari lokasi TPS atau nama jalan">
                <button type="button" id="searchButton" class="btn btn-primary btn-sm">Cari</button>
                <div id="searchResults" class="search-results" aria-live="polite"></div>
            </div>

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

window.SM_ROLE = @json(auth()->user()?->role);
window.API_MONITORING = "{{ route('api.monitoring') }}";
window.SUPIR_TPS_IDS = @json($supirTpsIds ?? []);
window.SUPIR_LAPORAN = @json($supirLaporan ?? []);
</script>
<script src="{{ asset('js/map.js') }}"></script>
@endpush