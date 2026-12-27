@extends('layouts.app')

@section('title', 'Rekapitulasi Bulanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-calendar-month"></i> Rekapitulasi Bulanan</h2>
        <p class="text-muted mb-0" data-ajax-sync="subtitle">Periode: {{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->locale('id')->translatedFormat('F Y') }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.laporan.bulanan', ['bulan' => $bulan, 'kelas_id' => $kelasId, 'export' => 'pdf']) }}" data-ajax-sync="export-pdf" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
        <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.laporan.bulanan') }}" method="GET" data-ajax-filter="laporan-bulanan-results" class="row g-3 align-items-end">
            <div class="col-md-5"><label class="form-label fw-semibold">Bulan</label><input type="month" name="bulan" class="form-control" value="{{ $bulan }}"></div>
            <div class="col-md-5">
                <label class="form-label fw-semibold">Kelas</label>
                <select name="kelas_id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)<option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><a href="{{ route('admin.laporan.bulanan') }}" data-ajax-reset class="btn btn-outline-secondary w-100">Reset</a></div>
        </form>
    </div>
</div>
<div id="laporan-bulanan-results" class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr><th>No</th><th>NISN</th><th>Nama Siswa</th><th>Kelas</th><th class="text-center">Hadir</th><th class="text-center">Dzuhur</th><th class="text-center">Izin</th><th class="text-center">Sakit</th><th class="text-center">Tidak Hadir</th></tr>
                </thead>
                <tbody>
                    @forelse($rekapitulasi as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><code>{{ $row->nisn }}</code></td>
                            <td class="fw-semibold">{{ $row->nama_lengkap }}</td>
                            <td>{{ $row->kelas->nama_kelas }}</td>
                            <td class="text-center"><span class="badge bg-success">{{ $row->total_hadir }}</span></td>
                            <td class="text-center"><span class="badge bg-primary">{{ $row->total_dzuhur }}</span></td>
                            <td class="text-center"><span class="badge bg-warning text-dark">{{ $row->total_izin }}</span></td>
                            <td class="text-center"><span class="badge bg-info">{{ $row->total_sakit }}</span></td>
                            <td class="text-center"><span class="badge bg-danger">{{ $row->total_tidak_hadir }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data siswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
