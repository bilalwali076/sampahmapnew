<!-- SIDEBAR MENU (Hanya Muncul di Desktop/Laptop) -->
<aside class="sidebar glass" id="sidebar">
    <div class="sidebar-header">
        <a class="brand" href="{{ route('beranda') }}">
            <svg class="brand-mark" viewBox="0 0 32 32">
                <use href="#i-logo" />
            </svg>
            <span class="brand-text" style="color: #fff;">SampahMap<small>Palembang</small></span>
        </a>
    </div>

    <nav class="sidebar-nav">
        @if(auth()->check() && auth()->user()->role === 'dlh')
        <a class="sidebar-link {{ request()->routeIs('dlh.dashboard') ? 'is-active' : '' }}"
            href="{{ route('dlh.dashboard') }}"><svg class="i">
                <use href="#i-home" />
            </svg> Dashboard</a>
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

        @elseif(auth()->check() && auth()->user()->role === 'supir')
        <a class="sidebar-link {{ request()->routeIs('supir.tugas_rutin') ? 'is-active' : '' }}"
            href="{{ route('supir.tugas_rutin') }}"><svg class="i">
                <use href="#i-home" />
            </svg> Tugas Rutin</a>
        <a class="sidebar-link {{ request()->routeIs('supir.tugas_laporan') ? 'is-active' : '' }}"
            href="{{ route('supir.tugas_laporan') }}"><svg class="i">
                <use href="#i-map" />
            </svg> Tugas Warga</a>

        <!-- 🔥 INI YANG DIGANTI -->
        <a class="sidebar-link {{ request()->routeIs('supir.riwayat_tugas') ? 'is-active' : '' }}"
            href="{{ route('supir.riwayat_tugas') }}"><svg class="i">
                <use href="#i-book" />
            </svg> Riwayat Tugas</a>
        <a class="sidebar-link {{ request()->routeIs('supir.profil') ? 'is-active' : '' }}"
            href="{{ route('supir.profil') }}"><svg class="i">
                <use href="#i-user" />
            </svg> Profil Saya</a>
        @elseif(auth()->check() && auth()->user()->role === 'masyarakat')
        <a class="sidebar-link {{ request()->routeIs('beranda') ? 'is-active' : '' }}"
            href="{{ route('beranda') }}"><svg class="i">
                <use href="#i-home" />
            </svg> Beranda</a>
        <a class="sidebar-link {{ request()->routeIs('peta') ? 'is-active' : '' }}" href="{{ route('peta') }}"><svg
                class="i">
                <use href="#i-map" />
            </svg> Peta Sampah</a>
        <a class="sidebar-link {{ request()->routeIs('lapor') ? 'is-active' : '' }}" href="{{ route('lapor') }}"><svg
                class="i">
                <use href="#i-plus" />
            </svg> Laporkan Sampah</a>
        <a class="sidebar-link {{ request()->routeIs('edukasi') ? 'is-active' : '' }}"
            href="{{ route('edukasi') }}"><svg class="i">
                <use href="#i-book" />
            </svg> Edukasi</a>
        <a class="sidebar-link {{ request()->routeIs('riwayat') ? 'is-active' : '' }}"
            href="{{ route('riwayat') }}"><svg class="i">
                <use href="#i-list" />
            </svg> Riwayat Lapor</a>
        <a class="sidebar-link {{ request()->routeIs('tentang') ? 'is-active' : '' }}"
            href="{{ route('tentang') }}"><svg class="i">
                <use href="#i-info" />
            </svg> Tentang</a>
        @endif

        <hr style="border-color: rgba(255,255,255,0.2); margin: 15px 0;">
        <a class="sidebar-link" href="{{ route('logout') }}"
            onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();">
            <svg class="i">
                <use href="#i-x" />
            </svg> Logout
        </a>
        <form id="logout-form-sidebar" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
    </nav>
</aside>