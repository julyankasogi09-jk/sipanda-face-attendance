<div class="nav-group-label">Utama</div>
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('wali.dashboard') ? 'active' : '' }}" href="{{ route('wali.dashboard') }}">
            <i class="bi bi-house-door"></i> Dashboard
        </a>
    </li>
</ul>

<div class="nav-group-label">Kehadiran Kelas</div>
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('wali.absensi.index') ? 'active' : '' }}" href="{{ route('wali.absensi.index') }}">
            <i class="bi bi-calendar-check"></i> Absensi Harian
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('wali.absensi.rekap') ? 'active' : '' }}" href="{{ route('wali.absensi.rekap') }}">
            <i class="bi bi-bar-chart"></i> Rekap Bulanan
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('wali.pengajuan-izin.*') ? 'active' : '' }}" href="{{ route('wali.pengajuan-izin.index') }}">
            <i class="bi bi-file-earmark-text"></i> Izin &amp; Sakit Siswa
        </a>
    </li>
</ul>
