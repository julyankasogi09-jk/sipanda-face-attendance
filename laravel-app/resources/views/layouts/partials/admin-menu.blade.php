<div class="nav-group-label">Utama</div>
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-house-door"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.kiosk.*') ? 'active' : '' }}" href="{{ route('admin.kiosk.index') }}">
            <i class="bi bi-camera-video"></i> Kiosk Scan Wajah
        </a>
    </li>
</ul>

<div class="nav-group-label">Master Data</div>
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}" href="{{ route('admin.kelas.index') }}">
            <i class="bi bi-building"></i> Data Kelas
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}" href="{{ route('admin.siswa.index') }}">
            <i class="bi bi-people"></i> Data Siswa &amp; Wajah
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
            <i class="bi bi-person-badge"></i> Akun Wali Kelas
        </a>
    </li>
</ul>

<div class="nav-group-label">Absensi &amp; Izin</div>
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.jam-absensi.*') ? 'active' : '' }}" href="{{ route('admin.jam-absensi.index') }}">
            <i class="bi bi-clock"></i> Jam Absensi
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}" href="{{ route('admin.absensi.index') }}">
            <i class="bi bi-clipboard-check"></i> Data Absensi
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.pengajuan-izin.*') ? 'active' : '' }}" href="{{ route('admin.pengajuan-izin.index') }}">
            <i class="bi bi-file-earmark-text"></i> Pengajuan Izin
        </a>
    </li>
</ul>

<div class="nav-group-label">Laporan</div>
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}" href="{{ route('admin.laporan.index') }}">
            <i class="bi bi-file-earmark-bar-graph"></i> Rekap &amp; Laporan
        </a>
    </li>
</ul>
