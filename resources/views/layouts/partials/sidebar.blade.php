<aside class="sidebar" id="sidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <img src="{{ url('storage/logodiskannak.png') }}" alt="Logo" class="logo-img">
            <h5 class="sidebar-title">SILAKBAN</h5>
        </div>
        <button class="sidebar-close d-lg-none" id="sidebarClose">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- Sidebar Menu -->
    <nav>
        <ul class="sidebar-menu">
            <!-- Dashboard - tersedia untuk semua role -->
            <li>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                @elseif(auth()->user()->role === 'petugas')
                    <a href="{{ route('petugas.dashboard') }}" class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                @else
                    <a href="{{ route('peternak.dashboard') }}" class="{{ request()->routeIs('peternak.dashboard') ? 'active' : '' }}">
                @endif
                    <i class="bi bi-house-door"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Menu khusus Peternak -->
            @if(auth()->user()->role === 'peternak')
                <li>
                    <a href="{{ route('peternak.profil.kelompok') }}"
                    class="{{ request()->routeIs('peternak.profil.kelompok*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i>
                        <span>Profil Kelompok</span>
                    </a>
                </li>
            @endif

            <!-- Menu untuk Admin dan Petugas -->
            @if(in_array(auth()->user()->role, ['admin', 'petugas']))
                <li>
                    <a href="{{ route('kelompok.index') }}"
                    class="{{ request()->routeIs('kelompok.index*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i>
                        <span>Lihat Kelompok Peternak</span>
                    </a>
                </li>
            @endif

            <!-- Menu khusus Admin -->
            @if(auth()->user()->role === 'admin')
                <li>
                    <a href="{{ route('admin.manajer-akun.index') }}"
                    class="{{ request()->routeIs('admin.manajer-akun*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear"></i>
                        <span>Manajer Akun</span>
                    </a>
                </li>
            @endif

            <!-- Ekspor Data untuk Admin dan Petugas -->
            @if(in_array(auth()->user()->role, ['admin', 'petugas']))
                <li>
                    <a href="{{ route('ekspor.index') }}"
                    class="{{ request()->routeIs('ekspor.index*') ? 'active' : '' }}">
                        <i class="bi bi-download"></i>
                        <span>Ekspor Data</span>
                    </a>
                </li>
            @endif
        </ul>
    </nav>

</aside>