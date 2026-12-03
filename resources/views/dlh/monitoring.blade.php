@extends('layouts.app')

@section('content')
<div class="relative h-[calc(100vh-56px)]">
    <div
        class="absolute top-4 left-4 z-[1000] bg-white rounded-xl shadow-lg px-5 py-4 text-sm border border-green-100 min-w-[250px]">
        <div class="font-bold text-green-700 text-base flex items-center gap-2">
            <span>🚛</span> Live Tracking Armada
        </div>
        <div id="status" class="text-xs font-medium text-gray-500 mt-2 flex items-center gap-2">
            <div class="w-2 h-2 rounded-full bg-gray-300 animate-pulse"></div>
            Menghubungkan...
        </div>
    </div>
    <div id="map" class="w-full h-full z-0"></div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('map').setView([-2.9761, 104.7754], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap',
        maxZoom: 19
    }).addTo(map);

    const markers = {};
    const markerLaporan = {}; // Penampung Laporan
    const markerTps = {}; // Penampung TPS

    let activeRoute = null;
    let activeDestination = null;
    let timerCount = 0;
    let currentDestLat = null;
    let currentDestLng = null;
    const statusEl = document.getElementById('status');
    const API_URL = "{{ route('api.monitoring') }}";

    function createTruckIcon(plat) {
        return L.divIcon({
            html: `<div style="position:relative; text-align:center;"><div style="font-size:30px; text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">🚛</div><div style="background:#059669; color:white; font-weight:bold; font-size:10px; padding:2px 6px; border-radius:6px; margin-top:-5px; white-space:nowrap; box-shadow:0 2px 4px rgba(0,0,0,0.3);">${plat}</div></div>`,
            className: 'bg-transparent',
            iconSize: [40, 50],
            iconAnchor: [20, 50]
        });
    }

    function createDestIcon(alamat) {
        return L.divIcon({
            html: `<div style="position:relative; text-align:center;"><div style="font-size: 28px; text-shadow: 1px 1px 3px rgba(0,0,0,0.4);">📍</div><div style="background:#f59e0b; color:white; font-weight:bold; font-size:11px; padding:3px 8px; border-radius:6px; margin-top:-5px; white-space:nowrap; box-shadow:0 2px 4px rgba(0,0,0,0.3);">${alamat}</div></div>`,
            className: 'bg-transparent',
            iconSize: [150, 50],
            iconAnchor: [75, 50]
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

    async function drawRoute(truckLat, truckLng, destLat, destLng, plat, alamat) {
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

            map.fitBounds(activeRoute.getBounds(), {
                padding: [50, 50]
            });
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
            const json = await res.json();

            // --- 1. GAMBAR TRUK & RUTE ---
            const data = json.data || [];
            const seen = new Set();
            let trukDiproses = null;

            data.forEach(item => {
                seen.add(item.armada_id);
                const pos = [item.latitude, item.longitude];
                if (markers[item.armada_id]) {
                    markers[item.armada_id].setLatLng(pos);
                } else {
                    markers[item.armada_id] = L.marker(pos, {
                        icon: createTruckIcon(item.plat_nomor)
                    }).addTo(map);
                }
                // Hanya anggap "diproses" jika ada tujuan
                if (item.tujuan_lat && item.tujuan_lng) {
                    trukDiproses = item;
                }
            });

            Object.keys(markers).forEach(id => {
                if (!seen.has(parseInt(id))) {
                    map.removeLayer(markers[id]);
                    delete markers[id];
                    clearRoute(); // Hapus rute jika truk offline
                    statusEl.innerHTML =
                        `<span class="text-gray-500 font-bold">● Standby (Tidak ada tugas aktif)</span>`;
                }
            });

            // 🔥 PERBAIKAN: Jika tidak ada truk yang sedang diproses, bersihkan rute
            if (trukDiproses) {
                statusEl.innerHTML =
                    `<span class="text-green-600 font-bold">● LIVE: Memantau ${trukDiproses.plat_nomor} menuju TPS</span>`;
                // Cek jika koordinat tujuan berubah, atau rute belum digambar
                if (!activeRoute || currentDestLat !== trukDiproses.tujuan_lat || currentDestLng !==
                    trukDiproses.tujuan_lng) {
                    drawRoute(trukDiproses.latitude, trukDiproses.longitude, trukDiproses.tujuan_lat,
                        trukDiproses.tujuan_lng, trukDiproses.plat_nomor, trukDiproses.tujuan_alamat);
                }
            } else {
                // 🔥 INI KUNCINYA: Jika tidak ada tujuan, hapus semua garis dan pin tujuan
                statusEl.innerHTML =
                    `<span class="text-gray-500 font-bold">● Standby (Tidak ada tugas aktif)</span>`;
                clearRoute();
            }

            // --- 2. GAMBAR LAPORAN & TPS ---
            try {
                if (json.laporan_warga) {
                    json.laporan_warga.forEach(item => {
                        if (!markerLaporan[item.id]) {
                            const reportIcon = L.divIcon({
                                html: `<div style="font-size: 24px; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);">⚠️</div>`,
                                className: 'bg-transparent',
                                iconSize: [30, 30],
                                iconAnchor: [15, 30]
                            });
                            const marker = L.marker([item.latitude, item.longitude], {
                                icon: reportIcon
                            }).addTo(map);
                            marker.bindPopup(
                                `<b>Laporan Warga</b><br>${item.jenis_laporan}<br><small>${item.alamat}</small>`
                                );
                            markerLaporan[item.id] = marker;
                        }
                    });
                }

                if (json.semua_tps) {
                    json.semua_tps.forEach(item => {
                        const tpsIcon = L.divIcon({
                            html: `<div style="text-align:center;">
                                    <div style="font-size: 24px; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);">📍</div>
                                    <div style="background:#166534; color:white; font-weight:bold; font-size:10px; padding:2px 6px; border-radius:6px; margin-top:-5px; white-space:nowrap;">${item.nama}</div>
                                   </div>`,
                            className: 'bg-transparent',
                            iconSize: [40, 50],
                            iconAnchor: [20, 50]
                        });

                        if (markerTps[item.id]) {
                            markerTps[item.id].setIcon(tpsIcon);
                        } else {
                            const marker = L.marker([item.latitude, item.longitude], {
                                icon: tpsIcon
                            }).addTo(map);
                            marker.bindPopup(`<b>${item.nama}</b>`);
                            markerTps[item.id] = marker;
                        }
                    });
                }
            } catch (err) {
                console.warn("Gagal memuat TPS/Laporan:", err);
            }

        } catch (err) {
            statusEl.innerHTML = `<span class="text-red-500 font-bold">❌ Error Sinyal / API</span>`;
            console.error("API Error:", err);
        }
    }

    setInterval(ambilData, 3000);
    ambilData();
});
</script>
@endsection