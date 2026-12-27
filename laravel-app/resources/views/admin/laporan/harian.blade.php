@extends('layouts.app')

@section('title', 'Laporan Harian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-calendar-day"></i> Laporan Absensi Harian</h2>
        <p class="text-muted mb-0" data-ajax-sync="subtitle">{{ \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F Y') }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.laporan.harian', ['tanggal' => $tanggal, 'kelas_id' => $kelasId, 'export' => 'pdf']) }}" data-ajax-sync="export-pdf" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
        <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.laporan.harian') }}" method="GET" data-ajax-filter="laporan-harian-results" class="row g-3 align-items-end">
            <div class="col-md-5"><label class="form-label fw-semibold">Tanggal</label><input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}"></div>
            <div class="col-md-5">
                <label class="form-label fw-semibold">Kelas</label>
                <select name="kelas_id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)<option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><a href="{{ route('admin.laporan.harian') }}" data-ajax-reset class="btn btn-outline-secondary w-100">Reset</a></div>
        </form>
    </div>
</div>
<div id="laporan-harian-results" class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr><th>No</th><th>NISN</th><th>Nama Siswa</th><th>Kelas</th><th>Masuk</th><th>Dzuhur</th><th>Pulang</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($absensi as $i => $item)
                        @php $slug = str_replace(' ', '-', strtolower($item->status->nama_status)); @endphp
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><code>{{ $item->siswa->nisn }}</code></td>
                            <td class="fw-semibold">{{ $item->siswa->nama_lengkap }}</td>
                            <td>{{ $item->siswa->kelas->nama_kelas }}</td>
                            <td>{{ $item->jam_masuk ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') : '-' }}</td>
                            <td>{{ $item->jam_dzuhur ? \Carbon\Carbon::parse($item->jam_dzuhur)->format('H:i') : '-' }}</td>
                            <td>{{ $item->jam_pulang ? \Carbon\Carbon::parse($item->jam_pulang)->format('H:i') : '-' }}</td>
                            <td><span class="badge badge-status-{{ $slug }}">{{ $item->status->nama_status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data absensi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
