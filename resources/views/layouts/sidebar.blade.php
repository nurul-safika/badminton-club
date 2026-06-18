<aside class="sidebar" id="sidebar">
    <!-- Brand -->
    <div class="brand">
        <h3><i class="fas fa-shuttlecock"></i> BadmintonKu</h3>
        <small>Club Management</small>
    </div>

    <!-- Mode Badge Dinamis -->
    <div class="mode-badge">
        @if(Auth::user()->role == 'admin')
            <i class="fas fa-user-shield"></i> Mode Administrator
        @elseif(Auth::user()->role == 'pelatih')
            <i class="fas fa-user-shield"></i> Mode Pelatih
        @else
            <i class="fas fa-user-shield"></i> ● Mode Anggota
        @endif
    </div>

    <!-- Menu Label -->
    <div class="menu-label">MENU</div>

    <!-- Menu Dinamis -->
    <nav class="nav">
        <!-- Dashboard (semua role) -->
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i> Dashboard
        </a>

        @if(Auth::user()->role == 'admin')
            <!-- Menu Admin -->
            <a href="{{ route('anggota.index') }}" class="nav-link {{ request()->routeIs('anggota*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Manajemen Anggota
            </a>
            <a href="{{ route('pelatih.index') }}" class="nav-link {{ request()->routeIs('pelatih*') ? 'active' : '' }}">
                <i class="fas fa-chalkboard-teacher"></i> Manajemen Pelatih
            </a>
            <a href="{{ route('jadwal.index') }}" class="nav-link {{ request()->routeIs('jadwal*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Jadwal Latihan
            </a>
            <a href="{{ route('absensi.index') }}" class="nav-link {{ request()->routeIs('absensi*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i> Absensi
            </a>
            <a href="{{ route('turnamen.index') }}" class="nav-link {{ request()->routeIs('turnamen*') ? 'active' : '' }}">
                <i class="fas fa-trophy"></i> Turnamen
            </a>
            <a href="{{ route('prestasi.index') }}" class="nav-link {{ request()->routeIs('prestasi*') ? 'active' : '' }}">
                <i class="fas fa-medal"></i> Prestasi
            </a>
            <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i> Laporan
            </a>
            <a href="{{ route('settings') }}" class="nav-link {{ request()->routeIs('settings*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i> Pengaturan
            </a>

        @elseif(Auth::user()->role == 'pelatih')
            <!-- Menu Pelatih -->
            <a href="{{ route('anggota.index') }}" class="nav-link {{ request()->routeIs('anggota*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Daftar Anggota
            </a>
            <a href="{{ route('jadwal.index') }}" class="nav-link {{ request()->routeIs('jadwal*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Jadwal Latihan
            </a>
            <a href="{{ route('absensi.index') }}" class="nav-link {{ request()->routeIs('absensi*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i> Input Absensi
            </a>
            <a href="{{ route('turnamen.index') }}" class="nav-link {{ request()->routeIs('turnamen*') ? 'active' : '' }}">
                <i class="fas fa-trophy"></i> Turnamen
            </a>
            <a href="{{ route('prestasi.index') }}" class="nav-link {{ request()->routeIs('prestasi*') ? 'active' : '' }}">
                <i class="fas fa-medal"></i> Prestasi
            </a>
            <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile*') ? 'active' : '' }}">
                <i class="fas fa-user-circle"></i> Profil
            </a>

        @else
            <!-- Menu Anggota (sama persis seperti gambar) -->
            <a href="{{ route('jadwal.index') }}" class="nav-link {{ request()->routeIs('jadwal*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Jadwal Latihan
            </a>
            <a href="{{ route('absensi.member') }}" class="nav-link {{ request()->routeIs('absensi.member') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i> Absensi Saya
            </a>
            <a href="{{ route('turnamen.index') }}" class="nav-link {{ request()->routeIs('turnamen*') ? 'active' : '' }}">
                <i class="fas fa-trophy"></i> Turnamen
            </a>
            <a href="{{ route('prestasi.index') }}" class="nav-link {{ request()->routeIs('prestasi*') ? 'active' : '' }}">
                <i class="fas fa-medal"></i> Prestasi
            </a>
            <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile*') ? 'active' : '' }}">
                <i class="fas fa-user-circle"></i> Profil
            </a>
        @endif
    </nav>

    <!-- Footer Profile Dinamis -->
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="avatar">
                {{ substr(Auth::user()->name ?? 'U', 0, 1) }}{{ substr(Auth::user()->name ?? 'ser', 1, 1) }}
            </div>
            <div>
                <div class="user-name">{{ Auth::user()->name ?? 'User' }}</div>
                <div class="user-role">{{ ucfirst(Auth::user()->role ?? '') }}</div>
            </div>
        </div>
    </div>
</aside>

<style>
/* ===== SIDEBAR STYLING ===== */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    height: 100vh;
    background: #0f0f0f !important;
    border-right: 1px solid rgba(255,255,255,0.05);
    display: flex;
    flex-direction: column;
    padding: 20px 0 0 0;
    z-index: 1050;
    transition: transform 0.3s ease;
    overflow-y: auto;
    overflow-x: hidden;
}

.sidebar::-webkit-scrollbar { width: 4px; }
.sidebar::-webkit-scrollbar-track { background: #1a1a2e; }
.sidebar::-webkit-scrollbar-thumb { background: #00b894; border-radius: 10px; }

/* Brand */
.sidebar .brand {
    text-align: center;
    padding: 0 20px 20px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    flex-shrink: 0;
}
.sidebar .brand h3 {
    font-weight: 700;
    font-size: 1.6rem;
    background: linear-gradient(135deg, #00b894, #00cec9);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: 1px;
    margin-bottom: 0;
}
.sidebar .brand h3 i { -webkit-text-fill-color: #00b894; margin-right: 6px; }
.sidebar .brand small {
    color: #888;
    font-size: 0.75rem;
    display: block;
    margin-top: -2px;
    letter-spacing: 1px;
}

/* Mode Badge */
.mode-badge {
    margin: 16px 20px 10px;
    padding: 6px 14px;
    background: rgba(0, 184, 148, 0.15);
    border-radius: 30px;
    color: #00b894;
    font-size: 0.8rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid rgba(0, 184, 148, 0.1);
    justify-content: center;
    flex-shrink: 0;
}
.mode-badge i { font-size: 0.85rem; }

/* Menu Label */
.menu-label {
    color: #666;
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 1.5px;
    padding: 10px 20px 5px;
    text-transform: uppercase;
}

/* Menu */
.sidebar .nav {
    flex: 1;
    flex-direction: column;
    padding: 5px 15px 10px;
    gap: 2px;
    overflow-y: visible;
}
.sidebar .nav-link {
    color: #b0b0b0;
    padding: 10px 18px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 14px;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.2s;
    text-decoration: none;
    white-space: nowrap;
}
.sidebar .nav-link i {
    width: 22px;
    font-size: 1.1rem;
    text-align: center;
    color: #888;
}
.sidebar .nav-link:hover,
.sidebar .nav-link.active {
    background: rgba(0, 184, 148, 0.12);
    color: #00b894;
}
.sidebar .nav-link.active {
    background: rgba(0, 184, 148, 0.18);
    color: #fff;
    box-shadow: none !important;
}
.sidebar .nav-link:hover i,
.sidebar .nav-link.active i { color: #00b894; }

/* Footer Profile */
.sidebar-footer {
    padding: 16px 20px;
    border-top: 1px solid rgba(255,255,255,0.05);
    flex-shrink: 0;
    margin-top: 10px;
}
.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
}
.user-info .avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #00b894, #00cec9);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 700;
    font-size: 0.9rem;
    text-transform: uppercase;
}
.user-info .user-name { color: #fff; font-weight: 600; font-size: 0.95rem; }
.user-info .user-role { color: #aaa; font-size: 0.75rem; margin-top: -2px; }

/* Responsive */
@media (max-width: 991.98px) {
    .sidebar { transform: translateX(-100%); }
    .sidebar.show { transform: translateX(0); }
}
</style>