@extends('layouts.app')

@section('title', 'Laporan Absensi')

@section('content')
<div class="mb-4">
    <h2 class="mb-1"><i class="bi bi-file-earmark-bar-graph"></i> Laporan Absensi Siswa</h2>
    <p class="text-muted mb-0">SMK Negeri 1 Trimurjo</p>
</div>
<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body d-flex flex-column">
                <h4><i class="bi bi-calendar-day text-primary"></i> Laporan Harian</h4>
                <p class="text-muted flex-grow-1">Rincian kehadiran siswa per tanggal dan per kelas beserta ekspor PDF.</p>
                <a href="{{ route('admin.laporan.harian') }}" class="btn btn-primary">Buka Laporan Harian</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body d-flex flex-column">
                <h4><i class="bi bi-calendar-month text-success"></i> Rekapitulasi Bulanan</h4>
                <p class="text-muted flex-grow-1">Rekap total Hadir, Izin, Sakit, dan Tidak Hadir per siswa/kelas per bulan (PDF).</p>
                <a href="{{ route('admin.laporan.bulanan') }}" class="btn btn-success">Buka Laporan Bulanan</a>
            </div>
        </div>
    </div>
</div>
@endsection
