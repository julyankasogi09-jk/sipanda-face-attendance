@extends('layouts.app')

@section('title', 'Dashboard Wali Kelas')

@section('content')
@php
    $persenHadir = $totalSiswa > 0 ? round(($hadirHariIni / $totalSiswa) * 100) : 0;
@endphp

<div class="hero-banner mb-4">
    <div class="row align-items-center g-3" style="position: relative; z-index: 1;">
        <div class="col-lg-8">
            <div class="hero-chip mb-2">
                <i class="bi bi-calendar3"></i> {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </div>
            <h2 class="text-white mb-1" style="font-size: 1.45rem; font-weight: 700;">
                Halo, {{ auth()->user()->nama_lengkap }}
            </h2>
            <p class="mb-0" style="color: rgba(255,255,255,0.82); font-size: 0.88rem;">
                Wali Kelas: <strong>{{ $kelasDiampu->pluck('nama_kelas')->implode(', ') ?: 'Belum ditugaskan' }}</strong>
            </p>
        </div>
        <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2">
            <a href="{{ route('wali.pengajuan-izin.create') }}" class="btn flex-fill flex-lg-grow-0 fw-semibold" style="background: #F4C430; color: #141B2D; border: 0;">
                <i class="bi bi-file-earmark-plus"></i> Input Izin / Sakit
            </a>
            <a href="{{ route('wali.absensi.rekap') }}" class="btn flex-fill flex-lg-grow-0" style="background: rgba(255,255,255,0.16); color: #fff; border: 1px solid rgba(255,255,255,0.3);">
                <i class="bi bi-bar-chart"></i> Rekap
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="text-muted small fw-semibold">Total Siswa Kelas</div>
                <span class="kpi-icon" style="background: #EEF2FB; color: #24489D;"><i class="bi bi-people-fill"></i></span>
            </div>
            <div class="fs-2 fw-bold tabular-nums" style="line-height: 1.1;">{{ $totalSiswa }}</div>
            <div class="small text-muted mt-1">{{ $kelasDiampu->pluck('nama_kelas')->implode(', ') ?: '-' }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="text-muted small fw-semibold">Hadir Hari Ini</div>
                <span class="kpi-icon" style="background: #ECFDF3; color: #067647;"><i class="bi bi-check-circle-fill"></i></span>
            </div>
            <div class="fs-2 fw-bold tabular-nums" style="line-height: 1.1; color: #067647;">{{ $hadirHariIni }}</div>
            <div class="progress mt-2" style="height: 5px; background: #E6F4EC;">
                <div class="progress-bar" style="width: {{ $persenHadir }}%; background: #067647;"></div>
            </div>
            <div class="small text-muted mt-1 tabular-nums">{{ $persenHadir }}% kehadiran</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="text-muted small fw-semibold">Izin Pending</div>
                <span class="kpi-icon" style="background: #FFFAEB; color: #B54708;"><i class="bi bi-hourglass-split"></i></span>
            </div>
            <div class="fs-2 fw-bold tabular-nums" style="line-height: 1.1; color: #B54708;">{{ $izinPending }}</div>
            <div class="small text-muted mt-1">Menunggu proses</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5><i class="bi bi-calendar-check me-1 text-primary"></i> Kehadiran Hari Ini ({{ now()->format('d/m/Y') }})</h5>
        <a href="{{ route('wali.absensi.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        @if($absensiHariIni->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama Siswa</th>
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
                <i class="bi bi-calendar-x" style="font-size: 2rem; opacity: 0.4;"></i>
                <div class="small mt-2">Belum ada absensi hari ini di kelas Anda.</div>
            </div>
        @endif
    </div>
</div>
@endsection
