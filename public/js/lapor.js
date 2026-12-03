"use strict";

/* =====================================================
   LAPOR.JS (Versi Final: 1 Tombol 2 Fungsi)
===================================================== */

const locationPicker = document.getElementById("locationPicker");
const useCurrentLocation = document.getElementById("useCurrentLocation");
const getCurrentGPS = document.getElementById("getCurrentGPS");
const confirmLocation = document.getElementById("confirmLocation");
const cancelLocation = document.getElementById("cancelLocation");

const reportAddress = document.getElementById("reportAddress");
const latitudeInput = document.getElementById("latitude");
const longitudeInput = document.getElementById("longitude");
const tpsIdInput = document.getElementById("tps_id"); // Menyimpan ID TPS

const locationMessage = document.getElementById("locationMessage");
const selectedCoordinates = document.getElementById("selectedCoordinates");

const reportForm = document.getElementById("reportForm");
const reportPhoto = document.getElementById("reportPhoto");
const photoPreview = document.getElementById("photoPreview");

let reportMap = null;
let locationMarker = null;
let temporaryLocation = null;
let userLocationMarker = null;

function showLocationMessage(message, type = "info") {
  if (!locationMessage) return;
  locationMessage.textContent = message;
  locationMessage.dataset.type = type;
}

// Fungsi Haversine untuk menghitung jarak
function hitungJarak(lat1, lon1, lat2, lon2) {
    const R = 6371e3;
    const p1 = lat1 * Math.PI / 180;
    const p2 = lat2 * Math.PI / 180;
    const deltaP = (lat2 - lat1) * Math.PI / 180;
    const deltaL = (lon2 - lon1) * Math.PI / 180;
    const a = Math.sin(deltaP / 2) * Math.sin(deltaP / 2) +
              Math.cos(p1) * Math.cos(p2) *
              Math.sin(deltaL / 2) * Math.sin(deltaL / 2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return R * c;
}

function getMapElement() {
  return document.getElementById("reportMap");
}

function initializeReportMap() {
  if (reportMap) {
    setTimeout(() => reportMap.invalidateSize(), 100);
    return true;
  }
  if (!window.L) {
    showLocationMessage("Peta gagal dimuat. Periksa koneksi internet.", "error");
    return false;
  }

  const mapElement = getMapElement();
  if (!mapElement) return false;

  const palembangCenter = [-2.9761, 104.7754];
  reportMap = L.map(mapElement).setView(palembangCenter, 13);
  reportMap.attributionControl.setPrefix(false);
  window.SM.addBaseLayer(reportMap);

  // Klik bebas di peta (untuk lapor sampah biasa)
  reportMap.on("click", function (event) {
    selectTemporaryLocation(event.latlng.lat, event.latlng.lng);
  });

  setTimeout(() => { if (reportMap) reportMap.invalidateSize(); }, 200);
  return true;
}

// Tampilkan semua TPS di peta form BESERTA NAMANYA
function tampilkanSemuaTpsDiPeta() {
    if (typeof window.daftarTps !== 'undefined' && window.daftarTps.length > 0) {
        window.daftarTps.forEach(function(tps) {
            
            // 🔥 IKON TPS DENGAN LABEL NAMA
            const pinIcon = L.divIcon({
                html: `
                    <div style="position:relative; text-align:center; display:flex; flex-direction:column; align-items:center;">
                        <div style="font-size: 24px; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);">📍</div>
                        <div style="background:#166534; color:white; font-weight:bold; font-size:11px; padding:3px 6px; border-radius:4px; white-space:nowrap; box-shadow:0 2px 4px rgba(0,0,0,0.3); margin-top:-5px;">
                            ${tps.nama}
                        </div>
                    </div>
                `,
                className: 'bg-transparent',
                iconSize: [120, 50], // Ukuran area ikon
                iconAnchor: [60, 50] // Titik tengah bawah
            });

            const marker = L.marker([tps.latitude, tps.longitude], { icon: pinIcon }).addTo(reportMap);
            
            // Tombol merah untuk lapor TPS Penuh
            const popupContent = `
                <div style="text-align:center; padding: 5px;">
                    <b style="font-size: 14px;">${tps.nama}</b><br>
                    <button type="button" onclick="laporTpsPenuhDariPeta(${tps.id}, '${tps.nama}', ${tps.latitude}, ${tps.longitude})" style="background:#dc2626; color:white; border:none; padding:6px 12px; border-radius:6px; margin-top:8px; cursor:pointer; font-weight:bold; width:100%;">⚠️ Lapor TPS Ini Penuh</button>
                </div>
            `;
            marker.bindPopup(popupContent);
        });
    }
}

// Fungsi saat area kosong peta diklik
function selectTemporaryLocation(lat, lng) {
  temporaryLocation = { lat, lng };
  if (!reportMap && !initializeReportMap()) return;

  const selectedLatLng = [lat, lng];

  if (!locationMarker) {
    locationMarker = L.marker(selectedLatLng, {
      draggable: true,
      icon: window.SM.pinIcon("#166534", "pin"),
    }).addTo(reportMap);

    locationMarker.on("dragend", function () {
      const position = locationMarker.getLatLng();
      selectTemporaryLocation(position.lat, position.lng);
    });
  } else {
    locationMarker.setLatLng(selectedLatLng);
  }

  reportMap.setView(selectedLatLng, 16);
  if (selectedCoordinates) selectedCoordinates.textContent = `Koordinat: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
  if (confirmLocation) confirmLocation.disabled = false;
  
  // Kosongkan ID TPS karena ini laporan sampah biasa
  if (tpsIdInput) tpsIdInput.value = ""; 
  
  showLocationMessage("Lokasi dipilih. Tekan Gunakan lokasi ini.", "success");
}

// Fungsi saat tombol "Gunakan GPS saya" diklik
function getGPSLocation() {
  if (!navigator.geolocation) {
    showLocationMessage("Browser ini tidak mendukung GPS.", "error");
    return;
  }
  if (!initializeReportMap()) return;

  showLocationMessage("Sedang mengambil lokasi GPS...", "info");
  
  navigator.geolocation.getCurrentPosition(
    function (position) {
      const lat = position.coords.latitude;
      const lng = position.coords.longitude;
      
      reportMap.setView([lat, lng], 16);
      
      if (userLocationMarker) reportMap.removeLayer(userLocationMarker);
      userLocationMarker = L.circleMarker([lat, lng], {
          radius: 8, fillColor: "#3b82f6", color: "#ffffff", weight: 2, fillOpacity: 1
      }).addTo(reportMap).bindPopup("<b>Lokasi Anda Saat Ini</b>").openPopup();

      // Cek TPS terdekat (Radius 100m)
      if (typeof window.daftarTps !== 'undefined' && window.daftarTps.length > 0) {
          let tpsTerdekat = null;
          let jarakTerdekat = Infinity;

          window.daftarTps.forEach(function(tps) {
              const jarak = hitungJarak(lat, lng, tps.latitude, tps.longitude);
              if (jarak < jarakTerdekat) {
                  jarakTerdekat = jarak;
                  tpsTerdekat = tps;
              }
          });

          if (jarakTerdekat <= 100) {
              showLocationMessage("Anda berada di dekat " + tpsTerdekat.nama + " (" + Math.round(jarakTerdekat) + "m).", "success");
              
              const tpsButton = `
                <div style="text-align:center; margin-top: 10px;">
                    <button type="button" onclick="laporTpsPenuhDariPeta(${tpsTerdekat.id}, '${tpsTerdekat.nama}', ${tpsTerdekat.latitude}, ${tpsTerdekat.longitude})" style="background:#dc2626; color:white; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; font-weight:bold;">⚠️ Lapor TPS Ini Penuh</button>
                </div>
              `;
              
              L.popup()
                .setLatLng([tpsTerdekat.latitude, tpsTerdekat.longitude])
                .setContent(`<div style="text-align:center;"><b>${tpsTerdekat.nama}</b>${tpsButton}</div>`)
                .openOn(reportMap);
          } else {
              showLocationMessage("Lokasi GPS ditemukan. Silakan ketuk peta untuk menandai titik sampah.", "success");
          }
      }
    },
    function (error) {
      showLocationMessage("Gagal mengambil lokasi GPS. Pastikan izin lokasi aktif.", "error");
    },
    { enableHighAccuracy: true, timeout: 20000 }
  );
}

// Fungsi saat tombol merah "Lapor TPS Ini Penuh" di-klik
window.laporTpsPenuhDariPeta = function(id, nama, lat, lng) {
    if(tpsIdInput) tpsIdInput.value = id;
    if(reportAddress) reportAddress.value = "TPS " + nama;
    if(latitudeInput) latitudeInput.value = lat;
    if(longitudeInput) longitudeInput.value = lng;
    
    if(locationPicker) locationPicker.hidden = true;
    if(reportMap) reportMap.closePopup();
    
    showLocationMessage("TPS " + nama + " terpilih. Silakan isi deskripsi.", "success");
    alert("TPS " + nama + " berhasil dipilih untuk dilaporkan penuh!");
};

// Reverse Geocode
async function reverseGeocode(lat, lng) {
  const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&accept-language=id`;
  try {
    const response = await fetch(url);
    const data = await response.json();
    return data.display_name || "";
  } catch (error) {
    return "";
  }
}

async function confirmSelectedLocation() {
  if (!temporaryLocation) return;
  
  latitudeInput.value = temporaryLocation.lat.toFixed(7);
  longitudeInput.value = temporaryLocation.lng.toFixed(7);
  
  showLocationMessage("Koordinat tersimpan. Mencari alamat...", "info");
  if (locationPicker) locationPicker.hidden = true;

  const address = await reverseGeocode(temporaryLocation.lat, temporaryLocation.lng);
  
  if (address) {
    reportAddress.value = address;
    showLocationMessage("Alamat berhasil didapatkan.", "success");
  } else {
    showLocationMessage("Koordinat tersimpan. Silakan ketik alamat manual.", "success");
  }
}

function cancelLocationSelection() {
  if (locationPicker) locationPicker.hidden = true;
}

// Event Listeners
if (getCurrentGPS) getCurrentGPS.addEventListener("click", getGPSLocation);
if (confirmLocation) confirmLocation.addEventListener("click", confirmSelectedLocation);
if (cancelLocation) cancelLocation.addEventListener("click", cancelLocationSelection);

// TOMBOL UTAMA: BUKA PETA & TAMPILKAN TPS
if (useCurrentLocation) {
  useCurrentLocation.addEventListener("click", function () {
    if (!locationPicker) return;
    locationPicker.hidden = false;
    
    requestAnimationFrame(() => { 
        initializeReportMap(); 
        if(reportMap) {
            reportMap.invalidateSize(); 
            tampilkanSemuaTpsDiPeta(); // 🔥 Panggil fungsi menampilkan TPS
        }
    });
  });
}

/* =====================================================
/* =====================================================
   FITUR KOMPRESI FOTO (Ringan untuk Hosting)
===================================================== */
function compressImage(file) {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.readAsDataURL(file);
    reader.onload = (event) => {
      const img = new Image();
      img.src = event.target.result;
      img.onload = () => {
        const canvas = document.createElement("canvas");
        // Ukuran maksimal 800px (cukup jelas, ukuran file kecil)
        const MAX_WIDTH = 800; 
        const scaleSize = MAX_WIDTH / img.width;
        canvas.width = MAX_WIDTH;
        canvas.height = img.height * scaleSize;
        
        const ctx = canvas.getContext("2d");
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
        
        canvas.toBlob((blob) => {
          const newFile = new File([blob], file.name, { type: "image/jpeg", lastModified: Date.now() });
          resolve(newFile);
        }, "image/jpeg", 0.7); // Kualitas 70%
      };
      img.onerror = (err) => reject(err);
    };
    reader.onerror = (err) => reject(err);
  });
}

if (reportPhoto) {
  reportPhoto.addEventListener("change", async function () {
    const file = reportPhoto.files?.[0];
    if (!file) return;

    try {
      // Tampilkan preview
      if (photoPreview) {
        photoPreview.src = URL.createObjectURL(file);
        photoPreview.hidden = false;
      }

      // Kompres file
      const compressedFile = await compressImage(file);
      
      // Timpa file asli di form dengan file kompresi
      const dataTransfer = new DataTransfer();
      dataTransfer.items.add(compressedFile);
      reportPhoto.files = dataTransfer.files;
      
    } catch (error) {
      console.error("Gagal kompresi:", error);
    }
  });
}
document.addEventListener("DOMContentLoaded", function () {
  if (photoPreview) photoPreview.hidden = true;
});