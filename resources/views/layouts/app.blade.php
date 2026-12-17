<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#052e16">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SampahMap">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/png" sizes="32x32" href="/icons/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/icons/apple-touch-icon.png">
    <title>SampahMap Palembang</title>

    <!-- Anti-Flash Theme -->
    <script>
    (function() {
        const theme = localStorage.getItem('sm-theme');
        if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.setAttribute('data-theme', 'dark');
        } else {
            document.documentElement.setAttribute('data-theme', 'light');
        }
    })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
    <link rel="stylesheet" href="{{ asset('css/greenearth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/edukasi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang.css') }}">
    <link rel="stylesheet" href="{{ asset('css/lapor.css') }}">
    <link rel="stylesheet" href="{{ asset('css/premium-ui.css') }}">

    <style>
    /* 🔥 CSS SIDEBAR & LAYOUT MODERN */
    .app-layout {
        display: flex;
        min-height: 100vh;
        transition: all 0.3s ease;
    }

    .sidebar {
        width: 260px;
        background: #064E3B;
        color: white;
        display: flex;
        flex-direction: column;
        position: fixed;
        height: 100vh;
        left: 0;
        top: 0;
        z-index: 1200;
        padding: 20px 0;
        overflow-y: auto;
        transition: transform 0.3s ease;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
    }

    .sidebar.hide {
        transform: translateX(-100%);
    }

    .main-content {
        margin-left: 260px;
        flex: 1;
        width: calc(100% - 260px);
        display: flex;
        flex-direction: column;
        transition: all 0.3s ease;
        background: var(--bg);
    }

    .main-content.full {
        margin-left: 0;
        width: 100%;
    }

    .sidebar-header {
        padding: 0 20px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 12px;
        color: rgba(255, 255, 255, 0.7);
        padding: 12px 20px;
        text-decoration: none;
        font-size: 0.95rem;
        transition: 0.2s;
        border-left: 4px solid transparent;
    }

    .sidebar-link:hover {
        color: white;
        background: rgba(255, 255, 255, 0.05);
    }

    .sidebar-link.is-active {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border-left-color: #10B981;
        font-weight: 600;
    }

    .sidebar-link svg {
        width: 20px;
        height: 20px;
    }

    /* Tombol Hamburger */
    .toggle-btn {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        color: white;
        cursor: pointer;
        padding: 8px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
    }

    .toggle-btn:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .toggle-btn svg {
        width: 20px;
        height: 20px;
    }

    /* Header Atas */
    .top-header {
        display: flex;
        padding: 15px 20px;
        background: var(--card);
        border-bottom: 1px solid var(--line);
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 900;
    }

    .top-header .toggle-btn {
        color: var(--text);
        background: var(--card-2);
    }

    .top-header .toggle-btn:hover {
        background: var(--line);
    }

    .theme-toggle-btn {
        background: var(--card-2);
        border: none;
        font-size: 1.2rem;
        padding: 8px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.2s;
    }

    .theme-toggle-btn:hover {
        background: var(--line);
    }

    /* Overlay */
    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1150;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .sidebar-overlay.show {
        display: block;
        opacity: 1;
    }

    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .main-content {
            margin-left: 0 !important;
            width: 100% !important;
        }

        .top-header {
            padding: 15px;
        }

        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }
    }
    </style>
    @stack('css')
<style id="sm-splash-style">
#smSplash{position:fixed;inset:0;z-index:99999;background:radial-gradient(circle at 50% 38%,#065f46 0%,#052e16 68%,#02140a 100%);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;color:#ecfdf5;font-family:system-ui,-apple-system,sans-serif;transition:opacity .55s ease,visibility .55s ease;overflow:hidden}
#smSplash.sm-hide{opacity:0;visibility:hidden;pointer-events:none}
.sm-splash-stage{position:relative;width:128px;height:128px;display:grid;place-items:center}
.sm-splash-glow{position:absolute;inset:-18px;border-radius:40px;background:radial-gradient(circle,rgba(52,211,153,.35),transparent 68%);animation:smGlow 2.4s ease-in-out infinite}
.sm-splash-bg{width:112px;height:112px;border-radius:28px;background:linear-gradient(145deg,#10b981,#047857);box-shadow:0 18px 42px rgba(16,185,129,.38);display:grid;place-items:center;transform:scale(.55);opacity:0;animation:smBgIn .8s cubic-bezier(.2,.8,.2,1) forwards}
.sm-splash-svg{width:72px;height:72px;overflow:visible}
.sm-splash-svg path,.sm-splash-svg circle{fill:none;stroke:#ecfdf5;stroke-width:4;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:260;stroke-dashoffset:260;animation:smDraw 1.35s cubic-bezier(.4,0,.2,1) forwards}
.sm-splash-svg .sm-pin{animation-delay:.18s}
.sm-splash-svg .sm-leaf{stroke:#bbf7d0;animation-delay:.62s}
.sm-splash-svg .sm-vein{stroke:#bbf7d0;stroke-width:3;animation-delay:.86s}
.sm-splash-svg .sm-dot{fill:#fde68a;stroke:none;opacity:0;animation:smDot .4s ease forwards;animation-delay:1.15s}
.sm-splash-shine{position:absolute;inset:0;border-radius:28px;overflow:hidden;pointer-events:none}
.sm-splash-shine::after{content:"";position:absolute;top:-40%;left:-80%;width:60%;height:180%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.45),transparent);transform:skewX(-20deg);animation:smShine 1.5s ease .95s forwards}
.sm-splash-title{font-size:1.45rem;font-weight:800;letter-spacing:.4px;margin:6px 0 0;opacity:0;transform:translateY(10px);animation:smText .7s ease 1s forwards}
.sm-splash-sub{font-size:.8rem;color:#a7f3d0;opacity:0;animation:smText .7s ease 1.2s forwards}
.sm-splash-loading{font-size:.76rem;color:#6ee7b7;background:rgba(255,255,255,.08);border:1px solid rgba(110,231,183,.25);padding:6px 14px;border-radius:99px;opacity:0;animation:smHint 1s ease 1.5s forwards}
@keyframes smBgIn{to{transform:scale(1);opacity:1}}
@keyframes smDraw{to{stroke-dashoffset:0}}
@keyframes smDot{to{opacity:1}}
@keyframes smShine{to{left:130%}}
@keyframes smGlow{0%,100%{opacity:.6;transform:scale(.96)}50%{opacity:1;transform:scale(1.06)}}
@keyframes smText{to{opacity:1;transform:none}}
@keyframes smHint{to{opacity:1}}
@media(prefers-reduced-motion:reduce){.sm-splash-glow,.sm-splash-shine::after{animation:none}.sm-splash-bg,.sm-splash-svg path,.sm-splash-svg circle,.sm-splash-svg .sm-dot,.sm-splash-title,.sm-splash-sub,.sm-splash-loading{animation:none;opacity:1;transform:none;stroke-dashoffset:0}}
</style>
</head>

<body class="@yield('body_class')">
<div id="smSplash" role="dialog" aria-label="Pembuka SampahMap">
  <div class="sm-splash-stage">
    <div class="sm-splash-glow"></div>
    <div class="sm-splash-bg">
      <svg class="sm-splash-svg" viewBox="0 0 64 64" aria-hidden="true">
        <path class="sm-pin" d="M32 6C20.4 6 11 15.2 11 26.8 11 42.2 32 58 32 58s21-15.8 21-31.2C53 15.2 43.6 6 32 6z"/>
        <path class="sm-leaf" d="M24 34c7-1 13-6 14-15-8 1-14 6-14 15z"/>
        <path class="sm-vein" d="M24 34l8-8"/>
        <circle class="sm-dot" cx="46" cy="16" r="2.6"/>
      </svg>
      <div class="sm-splash-shine"></div>
    </div>
  </div>
  <h2 class="sm-splash-title">SampahMap Palembang</h2>
  <div class="sm-splash-sub">Sistem Informasi Persampahan</div>
  <div class="sm-splash-loading">Memuat aplikasi…</div>
</div>

    <div class="app-layout">
        <!-- 🔥 SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a class="brand" href="{{ route('beranda') }}"
                    style="text-decoration: none; color: white; display: flex; align-items: center; gap: 10px;">
                    <svg class="brand-mark" viewBox="0 0 32 32" style="width: 32px; height: 32px;">
                        <use href="#i-logo" />
                    </svg>
                    <span style="font-weight: 900; font-size: 1.2rem; letter-spacing: 0.5px;">SampahMap</span>
                </a>
                <button class="toggle-btn" id="closeSidebarDesktop" title="Tutup Menu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M15 18l-6-6 6-6" />
                    </svg>
                </button>
            </div>

            <nav class="sidebar-nav" style="flex: 1;">
                @auth
                <a class="sidebar-link {{ request()->routeIs('profile.edit') ? 'is-active' : '' }}"
                    href="{{ route('profile.edit') }}"><svg class="i">
                        <use href="#i-user" />
                    </svg> Profil Saya</a>
                @endauth
                <hr style="border-color: rgba(255,255,255,0.1); margin: 10px 20px;">

                @if(auth()->check() && auth()->user()->role === 'dlh')
                <a class="sidebar-link {{ request()->routeIs('dlh.dashboard') ? 'is-active' : '' }}"
                    href="{{ route('dlh.dashboard') }}"><svg class="i">
                        <use href="#i-home" />
                    </svg> Dashboard DLH</a>
                <a class="sidebar-link {{ request()->routeIs('dlh.laporan') ? 'is-active' : '' }}"
                    href="{{ route('dlh.laporan') }}"><svg class="i">
                        <use href="#i-list" />
                    </svg> Verifikasi Laporan</a>
                <a class="sidebar-link {{ request()->routeIs('dlh.monitoring') ? 'is-active' : '' }}"
                    href="{{ route('dlh.monitoring') }}"><svg class="i">
                        <use href="#i-map" />
                    </svg> Live Tracking</a>
                <a class="sidebar-link {{ request()->routeIs('dlh.riwayat_rutin') ? 'is-active' : '' }}"
                    href="{{ route('dlh.riwayat_rutin') }}"><svg class="i">
                        <use href="#i-book" />
                    </svg> Riwayat Rutin</a>
                <a class="sidebar-link {{ request()->routeIs('dlh.kelola_zona') ? 'is-active' : '' }}"
                    href="{{ route('dlh.kelola_zona') }}"><svg class="i">
                        <use href="#i-users" />
                    </svg> Kelola Zona</a>
                <a class="sidebar-link {{ request()->routeIs('dlh.users.index') ? 'is-active' : '' }}"
                    href="{{ route('dlh.users.index') }}"><svg class="i">
                        <use href="#i-user" />
                    </svg> Manajemen User</a>
                <a class="sidebar-link {{ request()->routeIs('dlh.tps.index') ? 'is-active' : '' }}"
                    href="{{ route('dlh.tps.index') }}"><svg class="i">
                        <use href="#i-plus" />
                    </svg> Tambah TPS</a>                <a class="sidebar-link {{ request()->routeIs('panduan') ? 'is-active' : '' }}"
                    href="{{ route('panduan') }}"><svg class="i">
                        <use href="#i-book" />
                    </svg> Buku Panduan</a>
                <a class="sidebar-link {{ request()->routeIs('tentang') ? 'is-active' : '' }}"
                    href="{{ route('tentang') }}"><svg class="i">
                        <use href="#i-info" />
                    </svg> Tentang Aplikasi</a>

                @elseif(auth()->check() && auth()->user()->role === 'supir')
                <a class="sidebar-link {{ request()->routeIs('supir.tugas_rutin') ? 'is-active' : '' }}"
                    href="{{ route('supir.tugas_rutin') }}"><svg class="i">
                        <use href="#i-home" />
                    </svg> Tugas Rutin</a>
                <a class="sidebar-link {{ request()->routeIs('supir.tugas_laporan') ? 'is-active' : '' }}"
                    href="{{ route('supir.tugas_laporan') }}"><svg class="i">
                        <use href="#i-list" />
                    </svg> Tugas Warga</a>
                <a class="sidebar-link {{ request()->routeIs('peta') ? 'is-active' : '' }}"
                    href="{{ route('peta') }}"><svg class="i">
                        <use href="#i-map" />
                    </svg> Peta</a>
                <a class="sidebar-link" href="#"><svg class="i">
                        <use href="#i-book" />
                    </svg> Riwayat Tugas</a>                <a class="sidebar-link {{ request()->routeIs('panduan') ? 'is-active' : '' }}"
                    href="{{ route('panduan') }}"><svg class="i">
                        <use href="#i-book" />
                    </svg> Buku Panduan</a>
                <a class="sidebar-link {{ request()->routeIs('tentang') ? 'is-active' : '' }}"
                    href="{{ route('tentang') }}"><svg class="i">
                        <use href="#i-info" />
                    </svg> Tentang Aplikasi</a>

                @elseif(auth()->check() && auth()->user()->role === 'masyarakat')
                <a class="sidebar-link {{ request()->routeIs('beranda') ? 'is-active' : '' }}"
                    href="{{ route('beranda') }}"><svg class="i">
                        <use href="#i-home" />
                    </svg> Beranda</a>
                <a class="sidebar-link {{ request()->routeIs('peta') ? 'is-active' : '' }}"
                    href="{{ route('peta') }}"><svg class="i">
                        <use href="#i-map" />
                    </svg> Peta Sampah</a>
                <a class="sidebar-link {{ request()->routeIs('lapor') ? 'is-active' : '' }}"
                    href="{{ route('lapor') }}"><svg class="i">
                        <use href="#i-plus" />
                    </svg> Laporkan Sampah</a>
                <a class="sidebar-link {{ request()->routeIs('edukasi') ? 'is-active' : '' }}"
                    href="{{ route('edukasi') }}"><svg class="i">
                        <use href="#i-book" />
                    </svg> Edukasi</a>
                <a class="sidebar-link {{ request()->routeIs('riwayat') ? 'is-active' : '' }}"
                    href="{{ route('riwayat') }}"><svg class="i">
                        <use href="#i-list" />
                    </svg> Riwayat Lapor</a>                <a class="sidebar-link {{ request()->routeIs('panduan') ? 'is-active' : '' }}"
                    href="{{ route('panduan') }}"><svg class="i">
                        <use href="#i-book" />
                    </svg> Buku Panduan</a>
                <a class="sidebar-link {{ request()->routeIs('tentang') ? 'is-active' : '' }}"
                    href="{{ route('tentang') }}"><svg class="i">
                        <use href="#i-info" />
                    </svg> Tentang Aplikasi</a>
                @else
                <a class="sidebar-link {{ request()->routeIs('beranda') ? 'is-active' : '' }}"
                    href="{{ route('beranda') }}"><svg class="i">
                        <use href="#i-home" />
                    </svg> Beranda</a>
                <a class="sidebar-link {{ request()->routeIs('peta') ? 'is-active' : '' }}"
                    href="{{ route('peta') }}"><svg class="i">
                        <use href="#i-map" />
                    </svg> Peta Sampah</a>
                <a class="sidebar-link {{ request()->routeIs('edukasi') ? 'is-active' : '' }}"
                    href="{{ route('edukasi') }}"><svg class="i">
                        <use href="#i-book" />
                    </svg> Edukasi</a>                <a class="sidebar-link {{ request()->routeIs('panduan') ? 'is-active' : '' }}"
                    href="{{ route('panduan') }}"><svg class="i">
                        <use href="#i-book" />
                    </svg> Buku Panduan</a>
                <a class="sidebar-link {{ request()->routeIs('tentang') ? 'is-active' : '' }}"
                    href="{{ route('tentang') }}"><svg class="i">
                        <use href="#i-info" />
                    </svg> Tentang Aplikasi</a>
                @endif
            </nav>

            <div style="padding: 16px 20px calc(28px + env(safe-area-inset-bottom));">
                <hr style="border-color: rgba(255,255,255,0.1); margin-bottom: 14px;">
                @auth
                <a class="sidebar-link" style="padding: 10px 0; border: none;" href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();">
                    <svg class="i">
                        <use href="#i-x" />
                    </svg> Logout Akun
                </a>
                <form id="logout-form-sidebar" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf
                </form>
                @else
                <a class="sidebar-link" style="padding: 10px 14px; border: none; background: #059669; color: #fff; border-radius: 10px; justify-content: center; font-weight: 700; margin-bottom: 8px;"
                    href="{{ route('login') }}">
                    <svg class="i">
                        <use href="#i-user" />
                    </svg> Masuk (Login)
                </a>
                <a class="sidebar-link" style="padding: 8px 14px; border: 1px solid rgba(255,255,255,0.25); color: #fff; border-radius: 10px; justify-content: center; font-size: 0.85rem;"
                    href="{{ route('register') }}">
                    Daftar Akun
                </a>
                @endauth
            </div>
        </aside>

        <div class="main-content" id="mainContent">
            <!-- 🔥 HEADER ATAS -->
            <header class="top-header">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <button class="toggle-btn" id="openSidebarDesktop" style="display: none;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <button class="toggle-btn" onclick="document.getElementById('sidebar').classList.toggle('show')"
                        style="display: none;" id="mobileMenuBtn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <a href="{{ route('beranda') }}" style="display: flex; align-items: center; gap: 8px; text-decoration: none; color: var(--text);">
                        <img src="/icons/favicon-32x32.png" alt="SampahMap" style="width: 24px; height: 24px; border-radius: 6px;">
                        <span style="font-weight: 800; font-size: 1rem; letter-spacing: -0.02em;">SampahMap</span>
                    </a>
                </div>

                <div style="display: flex; align-items: center; gap: 10px;">
                    <!-- 🔥 TOMBOL ONLINE/OFFLINE DI HEADER (Khusus Supir) -->
                    @if(auth()->check() && auth()->user()->role === 'supir')
                    <button id="btnToggleOnline"
                        class="btn {{ auth()->user()->is_online ? 'btn-primary' : 'btn-ghost' }} btn-sm"
                        style="font-weight: bold; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px;">
                        {{ auth()->user()->is_online ? '🟢 Online' : '🔴 Offline' }}
                    </button>
                    @endif

                    <!-- 🔥 TOMBOL LOGIN DI HEADER (Saat Belum Login) -->
                    @guest
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm"
                        style="font-weight: bold; font-size: 0.8rem; padding: 6px 14px; border-radius: 8px; text-decoration: none;">
                        Masuk
                    </a>
                    @endguest

                    <!-- 🔥 TOMBOL INSTALL PWA DI HP -->
                    <button type="button" id="btnInstallPwa" data-pwa-install class="btn btn-primary btn-sm"
                        style="display: none; align-items: center; gap: 5px; font-weight: bold; font-size: 0.78rem; padding: 6px 10px; border-radius: 8px;"
                        title="Instal Aplikasi SampahMap">
                        📲 Instal
                    </button>

                    <!-- Tombol Mode Gelap/Terang -->
                    <button type="button" class="theme-toggle-btn" data-theme-toggle title="Ubah Tema"><span
                            id="themeIcon">🌙</span></button>
                </div>
            </header>

            <!-- KONTEN HALAMAN -->
            <main id="main" style="flex: 1; padding-bottom: 80px;">
                @yield('content')
            </main>
        </div>
    </div>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- 🔥 NAVIGASI BAWAH DINAMIS -->
    <nav class="bottom-nav glass" aria-label="Navigasi bawah">

        {{-- DLH --}}
        @if(auth()->check() && auth()->user()->role === 'dlh')
        <a class="nav-item {{ request()->routeIs('dlh.dashboard') ? 'is-active' : '' }}"
            href="{{ route('dlh.dashboard') }}"><svg class="i">
                <use href="#i-home" />
            </svg><small>Dashboard</small></a>
        <a class="nav-item {{ request()->routeIs('dlh.laporan') ? 'is-active' : '' }}"
            href="{{ route('dlh.laporan') }}"><svg class="i">
                <use href="#i-list" />
            </svg><small>Verifikasi</small></a>
        <a class="nav-fab" href="{{ route('dlh.monitoring') }}"><span class="fab-icon"><svg class="i">
                    <use href="#i-map" />
                </svg></span><small>Live</small></a>
        <a class="nav-item {{ request()->routeIs('dlh.riwayat_rutin') ? 'is-active' : '' }}"
            href="{{ route('dlh.riwayat_rutin') }}"><svg class="i">
                <use href="#i-book" />
            </svg><small>Riwayat</small></a>
        <a class="nav-item {{ request()->routeIs('profile.edit') ? 'is-active' : '' }}"
            href="{{ route('profile.edit') }}"><svg class="i">
                <use href="#i-user" />
            </svg><small>Profil</small></a>

        {{-- SUPIR --}}
        @elseif(auth()->check() && auth()->user()->role === 'supir')
        <a class="nav-item {{ request()->routeIs('supir.tugas_rutin') ? 'is-active' : '' }}"
            href="{{ route('supir.tugas_rutin') }}"><svg class="i">
                <use href="#i-home" />
            </svg><small>Rutin</small></a>
        <a class="nav-item {{ request()->routeIs('supir.tugas_laporan') ? 'is-active' : '' }}"
            href="{{ route('supir.tugas_laporan') }}"><svg class="i">
                <use href="#i-list" />
            </svg><small>Warga</small></a>
        <a class="nav-item {{ request()->routeIs('peta') ? 'is-active' : '' }}"
            href="{{ route('peta') }}"><svg class="i">
                <use href="#i-map" />
            </svg><small>Peta</small></a>
        <a class="nav-item {{ request()->routeIs('profile.edit') ? 'is-active' : '' }}"
            href="{{ route('profile.edit') }}"><svg class="i">
                <use href="#i-user" />
            </svg><small>Profil</small></a>

        {{-- WARGA --}}
        @else
        <a class="nav-item {{ request()->routeIs('beranda') ? 'is-active' : '' }}" href="{{ route('beranda') }}"><svg
                class="i">
                <use href="#i-home" />
            </svg><small>Beranda</small></a>
        <a class="nav-item {{ request()->routeIs('peta') ? 'is-active' : '' }}" href="{{ route('peta') }}"><svg
                class="i">
                <use href="#i-map" />
            </svg><small>Peta</small></a>
        <a class="nav-fab" href="{{ route('lapor') }}"><span class="fab-icon"><svg class="i">
                    <use href="#i-plus" />
                </svg></span><small>Lapor</small></a>
        <a class="nav-item {{ request()->routeIs('edukasi') ? 'is-active' : '' }}" href="{{ route('edukasi') }}"><svg
                class="i">
                <use href="#i-book" />
            </svg><small>Edukasi</small></a>
        @auth
        <a class="nav-item {{ request()->routeIs('profile.edit') ? 'is-active' : '' }}"
            href="{{ route('profile.edit') }}"><svg class="i">
                <use href="#i-user" />
            </svg><small>Profil</small></a>
        @else
        <a class="nav-item {{ request()->routeIs('login') ? 'is-active' : '' }}"
            href="{{ route('login') }}"><svg class="i">
                <use href="#i-user" />
            </svg><small>Masuk</small></a>
        @endauth
        @endif
    </nav>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="{{ asset('js/theme.js') }}"></script>

    <!-- SCRIPT BUKA TUTUP SIDEBAR -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const openBtnDesktop = document.getElementById('openSidebarDesktop');
        const closeBtnDesktop = document.getElementById('closeSidebarDesktop');
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const overlay = document.getElementById('sidebarOverlay');

        function checkScreen() {
            if (window.innerWidth <= 768) {
                mobileBtn.style.display = 'flex';
                openBtnDesktop.style.display = 'none';
                closeBtnDesktop.style.display = 'none';
            } else {
                mobileBtn.style.display = 'none';
                closeBtnDesktop.style.display = 'flex';
                if (sidebar.classList.contains('hide')) {
                    openBtnDesktop.style.display = 'flex';
                } else {
                    openBtnDesktop.style.display = 'none';
                }
            }
        }

        window.addEventListener('resize', checkScreen);
        checkScreen();

        closeBtnDesktop.addEventListener('click', function() {
            sidebar.classList.add('hide');
            mainContent.classList.add('full');
            openBtnDesktop.style.display = 'flex';
        });

        openBtnDesktop.addEventListener('click', function() {
            sidebar.classList.remove('hide');
            mainContent.classList.remove('full');
            openBtnDesktop.style.display = 'none';
        });

        function openMobileSidebar() {
            sidebar.classList.add('show');
            overlay.classList.add('show');
        }

        function closeMobileSidebar() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }

        mobileBtn.addEventListener('click', openMobileSidebar);
        overlay.addEventListener('click', closeMobileSidebar);

        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    closeMobileSidebar();
                }
            });
        });
    });
    </script>

    <!-- 🔥 SCRIPT TOMBOL ONLINE/OFFLINE SUPIR -->
    @if(auth()->check() && auth()->user()->role === 'supir')
    <script>
    document.getElementById('btnToggleOnline')?.addEventListener('click', function() {
        const btn = this;
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
        btn.disabled = true;

        fetch("{{ route('api.toggle_online') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(async res => {
                if (res.status === 419) {
                    location.reload();
                    return null;
                }
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            })
            .then(data => {
                if (!data || typeof data.is_online === 'undefined') return;
                if (data.is_online) {
                    btn.innerHTML = '🟢 Online';
                    btn.classList.remove('btn-ghost');
                    btn.classList.add('btn-primary');
                } else {
                    btn.innerHTML = '🔴 Offline';
                    btn.classList.remove('btn-primary');
                    btn.classList.add('btn-ghost');
                }
            })
            .catch(err => console.error('Toggle online gagal:', err))
            .finally(() => {
                btn.disabled = false;
            });
    });
    </script>
    @endif

    <!-- 🔥 SCRIPT GPS TRACKER (Hanya untuk Supir) -->
    @if(auth()->check() && auth()->user()->role === 'supir')
    <script>
    (function() {
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;
        const url = "{{ route('api.tracking') }}";

        let lastSent = 0;
        let isSending = false;

        function send(pos) {
            const now = Date.now();
            if (isSending || now - lastSent < 3000) return; // kirim paling sering tiap 3 detik
            lastSent = now;
            isSending = true;

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json',
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        latitude: pos.coords.latitude,
                        longitude: pos.coords.longitude
                    }),
                })
                .then(r => r.json())
                .then(d => console.log('[tracking]', d))
                .catch(e => console.error('[tracking]', e))
                .finally(() => { isSending = false; });
        }

        navigator.geolocation.watchPosition(send,
            err => console.warn('GPS:', err.message), {
                enableHighAccuracy: true,
                maximumAge: 5000,
                timeout: 10000
            });
    })();
    </script>
    @endif

    @stack('js')

    <!-- 🔥 AUTO-UPDATE REALTIME 3 DETIK UNTUK SELURUH HALAMAN -->
    <script>
    (function() {
        const path = window.location.pathname;
        // Halaman form murni / peta dikelola oleh script petanya masing-masing
        const skipDomSwap = path.startsWith('/lapor') || path.startsWith('/profile') || path.endsWith('/selesai');
        let isSyncing = false;
        let lastMainSig = null;

        function stampSelects(root) {
            if (!root) return;
            root.querySelectorAll('select').forEach(s => {
                if (s.dataset.initVal === undefined) s.dataset.initVal = s.value;
            });
        }

        function normalizeHtml(html) {
            return String(html || '')
                .replace(/name="_token"\s+value="[^"]*"/g, 'name="_token"')
                .replace(/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/gi, '')
                .replace(/\s+/g, ' ')
                .trim();
        }

        function isUserInteracting(main) {
            const active = document.activeElement;
            if (active && main.contains(active) && ['INPUT', 'SELECT', 'TEXTAREA', 'BUTTON'].includes(active.tagName)) {
                return true;
            }
            const files = main.querySelectorAll('input[type="file"]');
            for (const f of files) {
                if (f.files && f.files.length > 0) return true;
            }
            const inputs = main.querySelectorAll('input:not([type="hidden"]):not([type="file"]):not([type="checkbox"]):not([type="radio"]), textarea');
            for (const inp of inputs) {
                if (inp.value !== inp.defaultValue) return true;
            }
            const selects = main.querySelectorAll('select');
            for (const sel of selects) {
                if (sel.dataset.initVal !== undefined && sel.value !== sel.dataset.initVal) return true;
            }
            if (main.querySelectorAll('.tps-row').length > 1) return true;
            return false;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const main = document.getElementById('main');
            if (main) {
                stampSelects(main);
                lastMainSig = normalizeHtml(main.innerHTML);
            }

            setInterval(async function() {
                if (document.hidden || isSyncing) return;

                // 1. Jika di Beranda (/), update statistik realtime dari /api/live-peta
                if (document.getElementById('previewMap') || document.getElementById('statLokasi')) {
                    isSyncing = true;
                    try {
                        const res = await fetch('/api/live-peta?t=' + Date.now(), {
                            headers: { 'Accept': 'application/json' },
                            credentials: 'same-origin'
                        });
                        if (res.ok) {
                            const data = await res.json();
                            if (data && data.stats) {
                                const elLok = document.getElementById('statLokasi');
                                const elAkt = document.getElementById('statAktif');
                                const elKon = document.getElementById('statKontributor');
                                if (elLok) elLok.textContent = data.stats.lokasi;
                                if (elAkt) elAkt.textContent = data.stats.laporan_aktif;
                                if (elKon) elKon.textContent = data.stats.kontributor;
                                document.querySelectorAll('[data-total-lokasi]').forEach(el => {
                                    el.textContent = data.stats.lokasi;
                                });
                            }
                        }
                    } catch (e) {} finally {
                        isSyncing = false;
                    }
                    return;
                }

                // 2. Halaman peta (/peta & /dlh/monitoring) sudah punya poller 3 detik khusus peta
                if (skipDomSwap || document.getElementById('map') || document.getElementById('reportMap')) {
                    return;
                }

                // 3. Halaman daftar / dashboard / verifikasi / riwayat / kelola / tugas supir
                const mainEl = document.getElementById('main');
                if (!mainEl || isUserInteracting(mainEl)) return;

                isSyncing = true;
                try {
                    const res = await fetch(window.location.href, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-Live-Sync': '1' },
                        credentials: 'same-origin',
                        cache: 'no-store'
                    });
                    if (!res.ok || res.redirected) return;
                    const html = await res.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');

                    // Sinkronkan tombol Online/Offline supir di header jika berubah
                    const curBtn = document.getElementById('btnToggleOnline');
                    const newBtn = doc.getElementById('btnToggleOnline');
                    if (curBtn && newBtn && !curBtn.disabled && curBtn.innerHTML.trim() !== newBtn.innerHTML.trim()) {
                        curBtn.innerHTML = newBtn.innerHTML;
                        curBtn.className = newBtn.className;
                    }

                    const newMain = doc.getElementById('main');
                    if (!newMain || isUserInteracting(mainEl)) return;

                    const nextSig = normalizeHtml(newMain.innerHTML);
                    if (lastMainSig !== null && nextSig !== lastMainSig) {
                        // Hapus tag script di dalam konten baru agar tidak deklarasi ulang variabel global
                        newMain.querySelectorAll('script').forEach(s => s.remove());
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                        mainEl.innerHTML = newMain.innerHTML;
                        if (csrf) {
                            mainEl.querySelectorAll('input[name="_token"]').forEach(inp => { inp.value = csrf; });
                        }
                        stampSelects(mainEl);
                        lastMainSig = normalizeHtml(mainEl.innerHTML);
                    } else {
                        lastMainSig = nextSig;
                    }
                } catch (e) {} finally {
                    isSyncing = false;
                }
            }, 3000);
        });
    })();
    </script>

<script id="sm-splash-script">
(function(){
  const splash = document.getElementById('smSplash');
  if (!splash) return;

  let jinglePlayed = false;

  function playJingle(){
    if (jinglePlayed) return;
    try {
      const audio = new Audio('/audio/intro.mp3');
      audio.volume = 0.55;
      let synthTried = false;

      function runSynth(){
        if (synthTried) return;
        synthTried = true;
        jinglePlayed = true;
        const Ctx = window.AudioContext || window.webkitAudioContext;
        if (!Ctx) return;
        const ctx = window.__smAudioCtx || (window.__smAudioCtx = new Ctx());
        if (ctx.state === 'suspended') ctx.resume().catch(function(){});
        const now = ctx.currentTime;
        const pad = ctx.createOscillator();
        const padGain = ctx.createGain();
        pad.type = 'triangle';
        pad.frequency.setValueAtTime(130.81, now);
        padGain.gain.setValueAtTime(0.0001, now);
        padGain.gain.exponentialRampToValueAtTime(0.04, now + 0.4);
        padGain.gain.exponentialRampToValueAtTime(0.0001, now + 4.2);
        pad.connect(padGain); padGain.connect(ctx.destination);
        pad.start(now); pad.stop(now + 4.3);
        const melody = [
          [523.25, 0.00], [659.25, 0.18], [783.99, 0.36], [1046.50, 0.54],
          [987.77, 0.80], [783.99, 1.00], [659.25, 1.20], [783.99, 1.40],
          [1046.50, 1.65], [1318.51, 1.90], [1567.98, 2.15]
        ];
        melody.forEach(function(item){
          const freq = item[0], t = now + item[1];
          const osc = ctx.createOscillator();
          const g = ctx.createGain();
          osc.type = 'sine';
          osc.frequency.setValueAtTime(freq, t);
          g.gain.setValueAtTime(0.0001, t);
          g.gain.exponentialRampToValueAtTime(0.085, t + 0.025);
          g.gain.exponentialRampToValueAtTime(0.0001, t + 0.85);
          osc.connect(g); g.connect(ctx.destination);
          osc.start(t); osc.stop(t + 0.9);
        });
      }

      audio.addEventListener('canplaythrough', function(){
        audio.play().then(function(){ jinglePlayed = true; }).catch(runSynth);
      }, { once: true });
      audio.addEventListener('error', runSynth, { once: true });
      audio.load();
      // Coba putar langsung
      const p = audio.play();
      if (p && p.catch) p.catch(runSynth);
      setTimeout(function(){ if (!jinglePlayed && audio.paused && audio.currentTime === 0) runSynth(); }, 500);
    } catch(e){}
  }

  // Coba putar otomatis saat halaman dibuka
  playJingle();

  // Kalau diblokir browser, begitu ada sentuhan/klik/scroll pertama langsung bunyi
  function unlockAudio(){
    if (!jinglePlayed) playJingle();
    window.removeEventListener('pointerdown', unlockAudio, true);
    window.removeEventListener('touchstart', unlockAudio, true);
    window.removeEventListener('click', unlockAudio, true);
    window.removeEventListener('keydown', unlockAudio, true);
    window.removeEventListener('scroll', unlockAudio, true);
  }
  window.addEventListener('pointerdown', unlockAudio, true);
  window.addEventListener('touchstart', unlockAudio, true);
  window.addEventListener('click', unlockAudio, true);
  window.addEventListener('keydown', unlockAudio, true);
  window.addEventListener('scroll', unlockAudio, { capture: true, passive: true });

  let closed = false;
  function closeSplash(){
    if (closed) return;
    closed = true;
    splash.classList.add('sm-hide');
    try { sessionStorage.setItem('sm_splash_seen', '1'); } catch(e){}
    setTimeout(function(){ splash.remove(); }, 620);
  }

  const seen = (function(){ try { return sessionStorage.getItem('sm_splash_seen'); } catch(e){ return null; } })();
  if (seen) {
    splash.remove();
  } else {
    // Tutup otomatis setelah animasi logo selesai
    setTimeout(closeSplash, 3000);
  }

  // Chime saat klik Masuk / Login
  window.smPlayChime = function(){
    try {
      const Ctx = window.AudioContext || window.webkitAudioContext;
      if (!Ctx) return;
      const ctx = window.__smAudioCtx || (window.__smAudioCtx = new Ctx());
      if (ctx.state === 'suspended') ctx.resume();
      const now = ctx.currentTime;
      [880, 1108.73, 1318.51].forEach(function(f, i){
        const o = ctx.createOscillator(), g = ctx.createGain();
        o.type = 'sine';
        o.frequency.setValueAtTime(f, now + i * 0.07);
        g.gain.setValueAtTime(0.0001, now + i * 0.07);
        g.gain.exponentialRampToValueAtTime(0.06, now + i * 0.07 + 0.02);
        g.gain.exponentialRampToValueAtTime(0.0001, now + i * 0.07 + 0.35);
        o.connect(g); g.connect(ctx.destination);
        o.start(now + i * 0.07); o.stop(now + i * 0.07 + 0.4);
      });
    } catch(e){}
  };
})();
</script>
</body>

</html>