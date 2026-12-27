@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
@php
    $persenWajah = $stats['total_siswa'] > 0 ? round(($stats['wajah_terdaftar'] / $stats['total_siswa']) * 100) : 0;
    $persenHadir = $stats['total_siswa'] > 0 ? round(($stats['hadir_hari_ini'] / $stats['total_siswa']) * 100) : 0;
@endphp

<!-- Institutional Hero Banner -->
<div class="hero-banner mb-4">
    <div class="row align-items-center g-3" style="position: relative; z-index: 1;">
        <div class="col-lg-8">
            <div class="hero-chip mb-2">
                <i class="bi bi-calendar3"></i> {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </div>
            <h2 class="text-white mb-1" style="font-size: 1.5rem; font-weight: 700;">
                Ringkasan Kehadiran Hari Ini
            </h2>
            <p class="mb-0" style="color: rgba(255,255,255,0.82); font-size: 0.88rem;">
                Pantau absensi masuk, sholat dzuhur, dan pulang siswa SMK Negeri 1 Trimurjo secara langsung.
            </p>
        </div>
        <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2">
            <a href="{{ route('admin.kiosk.index') }}" class="btn flex-fill flex-lg-grow-0 fw-semibold" style="background: #F4C430; color: #141B2D; border: 0;">
                <i class="bi bi-camera-video-fill"></i> Buka Kiosk
            </a>
            <a href="{{ route('admin.laporan.bulanan') }}" class="btn flex-fill flex-lg-grow-0" style="background: rgba(255,255,255,0.16); color: #fff; border: 1px solid rgba(255,255,255,0.3);">
                <i class="bi bi-file-earmark-bar-graph"></i> Rekap PDF
            </a>
        </div>
    </div>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="text-muted small fw-semibold">Siswa Aktif</div>
                <span class="kpi-icon" style="background: #EEF2FB; color: #24489D;"><i class="bi bi-people-fill"></i></span>
            </div>
            <div class="fs-2 fw-bold tabular-nums" style="line-height: 1.1;">{{ $stats['total_siswa'] }}</div>
            <div class="small text-muted mt-1">{{ $stats['total_kelas'] }} kelas terdaftar</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="text-muted small fw-semibold">Wajah Terdaftar</div>
                <span class="kpi-icon" style="background: #EFF8FF; color: #175CD3;"><i class="bi bi-person-bounding-box"></i></span>
            </div>
            <div class="fs-2 fw-bold tabular-nums" style="line-height: 1.1; color: #175CD3;">{{ $stats['wajah_terdaftar'] }}</div>
            <div class="progress mt-2" style="height: 5px; background: #E9EEF6;">
                <div class="progress-bar" style="width: {{ $persenWajah }}%; background: #175CD3;"></div>
            </div>
            <div class="small text-muted mt-1 tabular-nums">{{ $persenWajah }}% siap scan</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="text-muted small fw-semibold">Hadir Hari Ini</div>
                <span class="kpi-icon" style="background: #ECFDF3; color: #067647;"><i class="bi bi-check-circle-fill"></i></span>
            </div>
            <div class="fs-2 fw-bold tabular-nums" style="line-height: 1.1; color: #067647;">{{ $stats['hadir_hari_ini'] }}</div>
            <div class="progress mt-2" style="height: 5px; background: #E6F4EC;">
                <div class="progress-bar" style="width: {{ $persenHadir }}%; background: #067647;"></div>
            </div>
            <div class="small text-muted mt-1 tabular-nums">{{ $persenHadir }}% dari total siswa</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="text-muted small fw-semibold">Izin Pending</div>
                <span class="kpi-icon" style="background: #FFFAEB; color: #B54708;"><i class="bi bi-hourglass-split"></i></span>
            </div>
            <div class="fs-2 fw-bold tabular-nums" style="line-height: 1.1; color: #B54708;">{{ $stats['izin_pending'] }}</div>
            <div class="small text-muted mt-1">Menunggu verifikasi admin</div>
        </div>
    </div>
</div>

<!-- Quick Access Tiles -->
<div class="row g-2 g-md-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="{{ route('admin.kelas.index') }}" class="quick-tile">
            <i class="bi bi-building"></i>
            <div class="lh-sm">
                <div class="fw-semibold small">Data Kelas</div>
                <div class="text-muted" style="font-size: 0.72rem;">Atur kelas &amp; wali</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('admin.siswa.index') }}" class="quick-tile">
            <i class="bi bi-person-plus"></i>
            <div class="lh-sm">
                <div class="fw-semibold small">Siswa &amp; Wajah</div>
                <div class="text-muted" style="font-size: 0.72rem;">Import &amp; daftar wajah</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('admin.jam-absensi.index') }}" class="quick-tile">
            <i class="bi bi-clock"></i>
            <div class="lh-sm">
                <div class="fw-semibold small">Jam Absensi</div>
                <div class="text-muted" style="font-size: 0.72rem;">Masuk, dzuhur, pulang</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('admin.laporan.index') }}" class="quick-tile">
            <i class="bi bi-file-earmark-pdf"></i>
            <div class="lh-sm">
                <div class="fw-semibold small">Laporan PDF</div>
                <div class="text-muted" style="font-size: 0.72rem;">Harian &amp; bulanan</div>
            </div>
        </a>
    </div>
</div>

<div class="row g-3 g-md-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="bi bi-activity me-1 text-primary"></i> Aktivitas Absensi Hari Ini</h5>
                <a href="{{ route('admin.absensi.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @if($absensiHariIni->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Masuk</th>
                                    <th>Dzuhur</th>
                                    <th>Pulang</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($absensiHariIni as $item)
                                    @php $slug = str_replace(' ', '-', strtolower($item->status->nama_status)); @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="student-initial">{{ strtoupper(substr($item->siswa->nama_lengkap, 0, 1)) }}</span>
                                                <span class="fw-semibold">{{ $item->siswa->nama_lengkap }}</span>
                                            </div>
                                        </td>
                                        <td class="text-muted">{{ $item->siswa->kelas->nama_kelas }}</td>
                                        <td class="tabular-nums">{{ $item->jam_masuk ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') : '-' }}</td>
                                        <td class="tabular-nums">{{ $item->jam_dzuhur ? \Carbon\Carbon::parse($item->jam_dzuhur)->format('H:i') : '-' }}</td>
                                        <td class="tabular-nums">{{ $item->jam_pulang ? \Carbon\Carbon::parse($item->jam_pulang)->format('H:i') : '-' }}</td>
                                        <td><span class="badge badge-status-{{ $slug }}">{{ $item->status->nama_status }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-5 px-3">
                        <i class="bi bi-camera-video" style="font-size: 2rem; opacity: 0.4;"></i>
                        <div class="fw-semibold mt-2 mb-1">Belum ada catatan absensi hari ini</div>
                        <small>Buka Kiosk Scan Wajah untuk mulai mencatat kehadiran siswa.</small>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="bi bi-envelope-paper me-1" style="color: #B54708;"></i> Izin Menunggu</h5>
                <a href="{{ route('admin.pengajuan-izin.index') }}" class="btn btn-sm btn-outline-secondary">Kelola</a>
            </div>
            <div class="card-body">
                @forelse($izinPending as $izin)
                    <div class="d-flex justify-content-between align-items-start gap-2 {{ !$loop->last ? 'border-bottom pb-3 mb-3' : '' }}">
                        <div class="min-width-0">
                            <div class="fw-semibold text-truncate">{{ $izin->siswa->nama_lengkap }}</div>
                            <div class="small text-muted">{{ $izin->siswa->kelas->nama_kelas }} &middot; {{ $izin->tanggal_mulai->format('d/m/Y') }}</div>
                        </div>
                        <a href="{{ route('admin.pengajuan-izin.show', $izin) }}" class="btn btn-sm btn-outline-primary flex-shrink-0">Tinjau</a>
                    </div>
                @empty
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-check2-circle" style="font-size: 2rem; opacity: 0.4;"></i>
                        <div class="small mt-2">Tidak ada pengajuan izin yang menunggu.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
