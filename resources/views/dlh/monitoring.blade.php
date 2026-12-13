@extends('layouts.app')

@section('content')
<div style="position: relative; height: calc(100vh - 64px); width: 100%;">
    <div
        style="position: absolute; top: 16px; left: 16px; z-index: 1000; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); padding: 14px 18px; font-size: 0.875rem; border: 1px solid #dcfce7; min-width: 240px;">
        <div style="font-weight: 700; color: #15803d; font-size: 1rem; display: flex; align-items: center; gap: 8px;">
            <span>🚛</span> Live Tracking Armada
        </div>
        <div id="status" style="font-size: 0.75rem; font-weight: 500; color: #6b7280; margin-top: 8px; display: flex; align-items: center; gap: 8px;">
            Menghubungkan...
        </div>
    </div>
    <div id="map" style="position: absolute; inset: 0; width: 100%; height: 100%; z-index: 0;"></div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('map').setView([-2.9761, 104.7754], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap',
        maxZoom: 19
    }).addTo(map);

    const markers = {};
    const markerLaporan = {};
    const markerTps = {};

    let activeRoute = null;
    let activeDestination = null;
    let timerCount = 0;
    let currentDestLat = null;
    let currentDestLng = null;
    let lastDrawTime = 0;

    const statusEl = document.getElementById('status');
    const API_URL = "{{ route('api.monitoring') }}";

    // 🔥 IKON TRUK TOP-DOWN (Menempel di jalan)
    function createTruckIcon() {
        return L.divIcon({
            html: `
                <div style="position: relative; width: 24px; height: 44px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                    <!-- Badan Truk (Kontainer) -->
                    <div style="width: 20px; height: 26px; background: #ecfdf5; border: 2px solid #059669; border-radius: 3px; box-shadow: 0 2px 4px rgba(0,0,0,0.3); position: absolute; bottom: 2px;"></div>
                    <!-- Kepala Truk (Cabin) -->
                    <div style="width: 22px; height: 14px; background: #059669; border: 2px solid #064e3b; border-radius: 4px 4px 2px 2px; position: absolute; top: 2px; z-index: 2; box-shadow: 0 -2px 4px rgba(0,0,0,0.2);">
                        <!-- Kaca Depan -->
                        <div style="width: 14px; height: 4px; background: #a7f3d0; border-radius: 1px; margin: 3px auto 0 auto;"></div>
                    </div>
                    <!-- Ban Kiri -->
                    <div style="width: 4px; height: 8px; background: #1f2937; position: absolute; left: -1px; top: 8px; border-radius: 2px;"></div>
                    <div style="width: 4px; height: 8px; background: #1f2937; position: absolute; left: -1px; top: 28px; border-radius: 2px;"></div>
                    <!-- Ban Kanan -->
                    <div style="width: 4px; height: 8px; background: #1f2937; position: absolute; right: -1px; top: 8px; border-radius: 2px;"></div>
                    <div style="width: 4px; height: 8px; background: #1f2937; position: absolute; right: -1px; top: 28px; border-radius: 2px;"></div>
                    <!-- Titik GPS (Tengah) -->
                    <div style="width: 4px; height: 4px; background: red; border-radius: 50%; position: absolute; top: 20px; z-index: 3;"></div>
                </div>
            `,
            className: 'bg-transparent',
            iconSize: [24, 44],
            iconAnchor: [12, 22] // Titik tumpu di tengah truk agar pas di jalan
        });
    }

    function createDestIcon(alamat) {
        return L.divIcon({
            html: `<div style="position:relative; text-align:center;">
                    <div style="background:#f59e0b; color:white; width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:16px; border:3px solid white; box-shadow:0 4px 8px rgba(0,0,0,0.4); margin: 0 auto;">
                        <i class="fa-solid fa-flag-checkered"></i>
                    </div>
                    <div style="background:#f59e0b; color:white; font-weight:bold; font-size:11px; padding:3px 8px; border-radius:4px; margin-top:-5px; white-space:nowrap; box-shadow:0 2px 4px rgba(0,0,0,0.3); display:inline-block;">
                        ${alamat}
                    </div>
                   </div>`,
            className: 'bg-transparent',
            iconSize: [150, 50],
            iconAnchor: [75, 45]
        });
    }

    function clearRoute() {
        if (activeRoute) {
            map.removeLayer(activeRoute);
            activeRoute = null;
        }
        if (activeDestination) {
            map.removeLayer(activeDestination);
            activeDestination = null;
        }
        currentDestLat = null;
        currentDestLng = null;
    }

    async function drawRoute(truckLat, truckLng, destLat, destLng, plat, alamat, isNewRoute = true) {
        try {
            const url =
                `https://router.project-osrm.org/route/v1/driving/${truckLng},${truckLat};${destLng},${destLat}?overview=full&geometries=geojson`;
            const res = await fetch(url);
            const data = await res.json();
            if (data.code !== 'Ok') return;

            clearRoute();

            activeRoute = L.geoJSON(data.routes[0].geometry, {
                style: {
                    color: '#059669',
                    weight: 5,
                    opacity: 0.8
                }
            }).addTo(map);

            activeDestination = L.marker([destLat, destLng], {
                icon: createDestIcon(alamat),
                zIndexOffset: 1000
            }).addTo(map);

            currentDestLat = destLat;
            currentDestLng = destLng;

            if (isNewRoute) {
                map.fitBounds(activeRoute.getBounds(), {
                    padding: [50, 50]
                });
            }
        } catch (e) {
            console.error("Gagal load rute OSRM", e);
        }
    }

    async function ambilData() {
        timerCount++;
        try {
            statusEl.innerHTML =
                `<span class="text-blue-500 animate-pulse">Memuat data (Sinkronisasi #${timerCount})...</span>`;

            const res = await fetch(API_URL + '?t=' + new Date().getTime(), {
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const json = await res.json();

            // --- 1. GAMBAR TRUK & RUTE ---
            const data = json.data || [];
            const seen = new Set();
            let trukDiproses = null;

            data.forEach(item => {
                const key = String(item.supir_id || item.armada_id);
                seen.add(key);
                const pos = [item.latitude, item.longitude];

                if (markers[key]) {
                    markers[key].setLatLng(pos);
                } else {
                    const marker = L.marker(pos, {
                        icon: createTruckIcon(),
                        zIndexOffset: 1000
                    }).addTo(map);

                    // Plat nomor hanya muncul saat di-hover
                    marker.bindTooltip(`Truk: ${item.plat_nomor} (${item.supir})`, {
                        direction: 'top',
                        offset: [0, -20]
                    });
                    marker.bindPopup(`<b>Armada: ${item.plat_nomor}</b><br>Supir: ${item.supir}`);

                    markers[key] = marker;
                }

                if (item.tujuan_lat && item.tujuan_lng) {
                    trukDiproses = item;
                }
            });

            Object.keys(markers).forEach(id => {
                if (!seen.has(id)) {
                    map.removeLayer(markers[id]);
                    delete markers[id];
                    clearRoute();
                    statusEl.innerHTML =
                        `<span style="color:#6b7280;font-weight:700;">● Standby (Tidak ada tugas aktif)</span>`;
                }
            });

            const tpsCount = (json.semua_tps || []).length;
            const lapCount = (json.laporan_warga || []).length;
            const trukCount = data.length;

            if (trukDiproses) {
                statusEl.innerHTML =
                    `<span style="color:#16a34a;font-weight:700;">● LIVE: ${trukDiproses.plat_nomor} menuju TPS (${trukCount} supir · ${tpsCount} TPS · ${lapCount} laporan)</span>`;

                const now = Date.now();
                const isNewRoute = (!activeRoute || currentDestLat !== trukDiproses.tujuan_lat ||
                    currentDestLng !== trukDiproses.tujuan_lng);
                const isTimeToUpdate = (now - lastDrawTime > 15000); // 15 detik

                if (isNewRoute || isTimeToUpdate) {
                    lastDrawTime = now;
                    drawRoute(
                        trukDiproses.latitude, trukDiproses.longitude,
                        trukDiproses.tujuan_lat, trukDiproses.tujuan_lng,
                        trukDiproses.plat_nomor, trukDiproses.tujuan_alamat,
                        isNewRoute
                    );
                }
            } else {
                statusEl.innerHTML =
                    `<span style="color:#15803d;font-weight:700;">● Aktif: ${trukCount} supir online · ${tpsCount} TPS · ${lapCount} laporan</span>`;
                clearRoute();
            }

            // --- 2. GAMBAR LAPORAN & TPS ---
            if (Array.isArray(json.laporan_warga)) {
                json.laporan_warga.forEach(item => {
                    const lat = parseFloat(item.latitude);
                    const lng = parseFloat(item.longitude);
                    if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
                    if (!markerLaporan[item.id]) {
                        const reportIcon = L.divIcon({
                            html: `<div style="background:#DC2626; color:white; width:24px; height:24px; border-radius:50%; border:2px solid white; display:flex; align-items:center; justify-content:center; font-size:12px; box-shadow:0 2px 5px rgba(0,0,0,0.5);"><i class="fa-solid fa-triangle-exclamation"></i></div>`,
                            className: 'bg-transparent',
                            iconSize: [24, 24],
                            iconAnchor: [12, 12]
                        });
                        const marker = L.marker([lat, lng], {
                            icon: reportIcon
                        }).addTo(map);
                        marker.bindTooltip(`Laporan: ${item.jenis_laporan}`, {
                            direction: 'top',
                            offset: [0, -10]
                        });
                        marker.bindPopup(
                            `<b>Laporan Warga</b><br>${item.jenis_laporan}<br><small>${item.alamat}</small>`
                        );
                        markerLaporan[item.id] = marker;
                    }
                });
            }

            if (Array.isArray(json.semua_tps)) {
                json.semua_tps.forEach(item => {
                    const lat = parseFloat(item.latitude);
                    const lng = parseFloat(item.longitude);
                    if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
                    if (!markerTps[item.id]) {
                        const tpsIcon = L.divIcon({
                            html: `<div style="background:#166534; color:white; width:28px; height:28px; border-radius:50%; border:2px solid white; display:flex; align-items:center; justify-content:center; font-size:13px; box-shadow:0 2px 5px rgba(0,0,0,0.4);"><i class="fa-solid fa-trash-can"></i></div>`,
                            className: 'bg-transparent',
                            iconSize: [28, 28],
                            iconAnchor: [14, 14]
                        });
                        const marker = L.marker([lat, lng], {
                            icon: tpsIcon
                        }).addTo(map);
                        marker.bindTooltip(item.nama, {
                            direction: 'top',
                            offset: [0, -10]
                        });
                        marker.bindPopup(`<b>${item.nama}</b>`);
                        markerTps[item.id] = marker;
                    }
                });
            }

        } catch (err) {
            statusEl.innerHTML = `<span style="color:#dc2626;font-weight:700;">❌ Error: ${err.message}</span>`;
            console.error("API Error:", err);
        }
    }

    setInterval(function() {
        if (!document.hidden) ambilData();
    }, 10000);
    ambilData();
});
</script>
@endpush