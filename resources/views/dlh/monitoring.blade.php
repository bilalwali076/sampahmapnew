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
    const routesBySupir = {};
    const ROUTE_COLORS = ['#059669', '#2563eb', '#d97706', '#7c3aed', '#db2777', '#0891b2'];
    let colorIndex = 0;
    const supirColors = {};

    let timerCount = 0;
    let isFetching = false;

    const statusEl = document.getElementById('status');
    const API_URL = "{{ route('api.monitoring') }}";

    function colorForSupir(key) {
        if (!supirColors[key]) {
            supirColors[key] = ROUTE_COLORS[colorIndex % ROUTE_COLORS.length];
            colorIndex++;
        }
        return supirColors[key];
    }

    // 🔥 IKON TRUK TOP-DOWN (Warna mengikuti rute supir)
    function createTruckIcon(color = '#059669') {
        return L.divIcon({
            html: `
                <div style="position: relative; width: 24px; height: 44px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                    <!-- Badan Truk (Kontainer) -->
                    <div style="width: 20px; height: 26px; background: #f8fafc; border: 2px solid ${color}; border-radius: 3px; box-shadow: 0 2px 4px rgba(0,0,0,0.3); position: absolute; bottom: 2px;"></div>
                    <!-- Kepala Truk (Cabin) -->
                    <div style="width: 22px; height: 14px; background: ${color}; border: 2px solid #0f172a; border-radius: 4px 4px 2px 2px; position: absolute; top: 2px; z-index: 2; box-shadow: 0 -2px 4px rgba(0,0,0,0.2);">
                        <!-- Kaca Depan -->
                        <div style="width: 14px; height: 4px; background: #e2e8f0; border-radius: 1px; margin: 3px auto 0 auto;"></div>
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
            iconAnchor: [12, 22]
        });
    }

    function createDestIcon(label, color = '#f59e0b') {
        return L.divIcon({
            html: `<div style="position:relative; text-align:center;">
                    <div style="background:${color}; color:white; width:30px; height:30px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:14px; border:3px solid white; box-shadow:0 4px 8px rgba(0,0,0,0.4); margin: 0 auto;">
                        <i class="fa-solid fa-flag-checkered"></i>
                    </div>
                    <div style="background:${color}; color:white; font-weight:bold; font-size:10px; padding:2px 7px; border-radius:4px; margin-top:-4px; white-space:nowrap; box-shadow:0 2px 4px rgba(0,0,0,0.3); display:inline-block; max-width:200px; overflow:hidden; text-overflow:ellipsis;">
                        ${label}
                    </div>
                   </div>`,
            className: 'bg-transparent',
            iconSize: [200, 48],
            iconAnchor: [100, 44]
        });
    }

    function clearRouteFor(key) {
        const entry = routesBySupir[key];
        if (!entry) return;
        if (entry.routeLayer) map.removeLayer(entry.routeLayer);
        if (entry.destMarker) map.removeLayer(entry.destMarker);
        delete routesBySupir[key];
    }

    function fitAllActiveRoutes() {
        const layers = [];
        Object.values(routesBySupir).forEach(r => {
            if (r.routeLayer) layers.push(r.routeLayer);
            if (r.destMarker) layers.push(r.destMarker);
        });
        Object.values(markers).forEach(m => layers.push(m));
        if (layers.length > 0) {
            const group = L.featureGroup(layers);
            if (group.getBounds().isValid()) {
                map.fitBounds(group.getBounds(), { padding: [50, 50], maxZoom: 16 });
            }
        }
    }

    async function drawRouteForSupir(key, item, color, isNewRoute) {
        const entry = routesBySupir[key] || {};
        if (entry.drawing) return;
        entry.drawing = true;
        routesBySupir[key] = entry;

        try {
            const url =
                `https://router.project-osrm.org/route/v1/driving/${item.longitude},${item.latitude};${item.tujuan_lng},${item.tujuan_lat}?overview=full&geometries=geojson`;
            const res = await fetch(url);
            const data = await res.json();
            if (data.code !== 'Ok' || !data.routes || !data.routes[0]) return;

            // Pastikan supir masih aktif setelah request OSRM selesai
            if (!routesBySupir[key]) return;

            if (entry.routeLayer) map.removeLayer(entry.routeLayer);
            if (entry.destMarker) map.removeLayer(entry.destMarker);

            const routeLayer = L.geoJSON(data.routes[0].geometry, {
                style: {
                    color: color,
                    weight: 5,
                    opacity: 0.85
                }
            }).addTo(map);
            routeLayer.bindTooltip(`Rute ${item.supir} (${item.plat_nomor}) → ${item.tujuan_alamat}`);

            const shortLabel = `${item.supir}: ${item.tujuan_alamat}`;
            const destMarker = L.marker([item.tujuan_lat, item.tujuan_lng], {
                icon: createDestIcon(shortLabel, color),
                zIndexOffset: 950
            }).addTo(map);
            destMarker.bindPopup(`<b>Tujuan ${item.supir}</b><br>Armada: ${item.plat_nomor}<br>${item.tujuan_alamat}`);

            entry.routeLayer = routeLayer;
            entry.destMarker = destMarker;
            entry.destLat = item.tujuan_lat;
            entry.destLng = item.tujuan_lng;
            entry.truckLat = item.latitude;
            entry.truckLng = item.longitude;
            entry.lastDrawTime = Date.now();

            if (isNewRoute) {
                fitAllActiveRoutes();
            }
        } catch (e) {
            console.error("Gagal load rute OSRM untuk supir " + key, e);
        } finally {
            if (routesBySupir[key]) routesBySupir[key].drawing = false;
        }
    }

    async function ambilData() {
        if (isFetching) return;
        isFetching = true;
        timerCount++;
        try {
            const res = await fetch(API_URL + '?t=' + new Date().getTime(), {
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const json = await res.json();

            // --- 1. GAMBAR SEMUA TRUK & SEMUA RUTE AKTIF ---
            const data = json.data || [];
            const seen = new Set();
            const trukAktifList = [];
            const now = Date.now();

            data.forEach(item => {
                const key = String(item.supir_id || item.armada_id);
                const lat = parseFloat(item.latitude);
                const lng = parseFloat(item.longitude);
                if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;

                seen.add(key);
                const color = colorForSupir(key);
                const pos = [lat, lng];

                if (markers[key]) {
                    markers[key].setLatLng(pos);
                    markers[key].setPopupContent(`<b>Armada: ${item.plat_nomor}</b><br>Supir: ${item.supir}<br>Tujuan: ${item.tujuan_alamat}`);
                } else {
                    const marker = L.marker(pos, {
                        icon: createTruckIcon(color),
                        zIndexOffset: 1000
                    }).addTo(map);

                    marker.bindTooltip(`Truk: ${item.plat_nomor} (${item.supir})`, {
                        direction: 'top',
                        offset: [0, -20]
                    });
                    marker.bindPopup(`<b>Armada: ${item.plat_nomor}</b><br>Supir: ${item.supir}<br>Tujuan: ${item.tujuan_alamat}`);

                    markers[key] = marker;
                }

                const destLat = parseFloat(item.tujuan_lat);
                const destLng = parseFloat(item.tujuan_lng);
                const hasDest = Number.isFinite(destLat) && Number.isFinite(destLng);

                if (hasDest) {
                    const normalizedItem = Object.assign({}, item, {
                        latitude: lat,
                        longitude: lng,
                        tujuan_lat: destLat,
                        tujuan_lng: destLng
                    });
                    trukAktifList.push(normalizedItem);

                    const existing = routesBySupir[key];
                    const isNewRoute = !existing || !existing.routeLayer ||
                        existing.destLat !== destLat || existing.destLng !== destLng;
                    const movedMeters = (existing && Number.isFinite(existing.truckLat))
                        ? map.distance([lat, lng], [existing.truckLat, existing.truckLng])
                        : Infinity;
                    const isTimeToUpdate = movedMeters >= 15 || !existing || !existing.lastDrawTime || (now - existing.lastDrawTime > 9000);

                    if (isNewRoute || isTimeToUpdate) {
                        drawRouteForSupir(key, normalizedItem, color, isNewRoute);
                    }
                } else {
                    clearRouteFor(key);
                }
            });

            Object.keys(markers).forEach(id => {
                if (!seen.has(id)) {
                    map.removeLayer(markers[id]);
                    delete markers[id];
                    clearRouteFor(id);
                }
            });

            const tpsCount = (json.semua_tps || []).length;
            const lapCount = (json.laporan_warga || []).length;
            const trukCount = seen.size;

            if (trukAktifList.length > 0) {
                const names = trukAktifList.map(t => `<span style="color:${colorForSupir(String(t.supir_id || t.armada_id))};">${t.supir}</span>`).join(', ');
                statusEl.innerHTML =
                    `<span style="color:#15803d;font-weight:700;">● LIVE (${trukAktifList.length} rute): ${names} · ${tpsCount} TPS · ${lapCount} laporan</span>`;
            } else {
                statusEl.innerHTML =
                    `<span style="color:#15803d;font-weight:700;">● Aktif: ${trukCount} supir online · ${tpsCount} TPS · ${lapCount} laporan</span>`;
            }

            // --- 2. GAMBAR & SINKRONISASI LAPORAN & TPS (TAMBAH / UPDATE / HAPUS REALTIME 3 DETIK) ---
            const seenLap = new Set();
            if (Array.isArray(json.laporan_warga)) {
                json.laporan_warga.forEach(item => {
                    const lat = parseFloat(item.latitude);
                    const lng = parseFloat(item.longitude);
                    if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
                    const idKey = String(item.id);
                    seenLap.add(idKey);
                    if (markerLaporan[idKey]) {
                        markerLaporan[idKey].setLatLng([lat, lng]);
                    } else {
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
                        markerLaporan[idKey] = marker;
                    }
                });
            }
            Object.keys(markerLaporan).forEach(idKey => {
                if (!seenLap.has(idKey)) {
                    map.removeLayer(markerLaporan[idKey]);
                    delete markerLaporan[idKey];
                }
            });

            const seenTps = new Set();
            if (Array.isArray(json.semua_tps)) {
                json.semua_tps.forEach(item => {
                    const lat = parseFloat(item.latitude);
                    const lng = parseFloat(item.longitude);
                    if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
                    const idKey = String(item.id);
                    seenTps.add(idKey);
                    if (markerTps[idKey]) {
                        markerTps[idKey].setLatLng([lat, lng]);
                        markerTps[idKey].setPopupContent(`<b>${item.nama}</b>`);
                    } else {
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
                        markerTps[idKey] = marker;
                    }
                });
            }
            Object.keys(markerTps).forEach(idKey => {
                if (!seenTps.has(idKey)) {
                    map.removeLayer(markerTps[idKey]);
                    delete markerTps[idKey];
                }
            });

        } catch (err) {
            statusEl.innerHTML = `<span style="color:#dc2626;font-weight:700;">❌ Error: ${err.message}</span>`;
            console.error("API Error:", err);
        } finally {
            isFetching = false;
        }
    }

    setInterval(function() {
        if (!document.hidden) ambilData();
    }, 3000);
    ambilData();
});
</script>
@endpush