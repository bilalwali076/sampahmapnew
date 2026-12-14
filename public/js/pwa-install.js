/* SampahMap PWA installer: register service worker + floating install button (all pages) */
(function () {
  if ("serviceWorker" in navigator) {
    window.addEventListener("load", function () {
      navigator.serviceWorker.register("/sw.js").catch(function () {});
    });
  }

  var standalone = window.matchMedia("(display-mode: standalone)").matches || window.navigator.standalone === true;
  if (standalone || document.querySelector("[data-pwa-install]")) return; // app layout has its own button (theme.js)

  var ua = navigator.userAgent;
  var isIOS = /iPad|iPhone|iPod/.test(ua) || (navigator.platform === "MacIntel" && navigator.maxTouchPoints > 1);
  var deferred = null;

  var btn = document.createElement("button");
  btn.type = "button";
  btn.textContent = "📲 Instal SampahMap";
  btn.style.cssText = "position:fixed;right:16px;bottom:16px;z-index:9999;display:none;background:#059669;color:#fff;border:none;border-radius:999px;padding:12px 18px;font-weight:700;font-size:14px;box-shadow:0 6px 16px rgba(0,0,0,.25);cursor:pointer;";
  document.addEventListener("DOMContentLoaded", function () { document.body.appendChild(btn); });

  if (isIOS || /Android/i.test(ua)) btn.style.display = "block";

  window.addEventListener("beforeinstallprompt", function (e) {
    e.preventDefault();
    deferred = e;
    btn.style.display = "block";
  });
  window.addEventListener("appinstalled", function () { btn.style.display = "none"; });

  btn.addEventListener("click", function () {
    if (deferred) {
      deferred.prompt();
      deferred.userChoice.finally(function () { deferred = null; });
    } else if (isIOS) {
      alert('Instal di iPhone/iPad (Safari):\n1. Ketuk ikon Share (kotak panah ke atas)\n2. Pilih "Add to Home Screen / Tambahkan ke Layar Utama"');
    } else {
      alert('Instal di HP:\n1. Buka di Chrome\n2. Ketuk menu ⋮ → "Instal aplikasi" / "Tambahkan ke layar utama"\n\nJika ikon tidak muncul: Pengaturan → Aplikasi → Chrome → Izin → aktifkan "Pintasan layar utama".');
    }
  });
})();
