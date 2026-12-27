@extends('layouts.app')

@section('title', 'Data Absensi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-clipboard-check"></i> Data Absensi Siswa</h2>
        <p class="text-muted mb-0">Pantau dan kelola catatan kehadiran harian siswa</p>
    </div>
    <a href="{{ route('admin.absensi.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Input Manual</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.absensi.index') }}" method="GET" data-ajax-filter="absensi-results" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kelas</label>
                <select name="kelas_id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="status_id" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach($statusList as $s)
                        <option value="{{ $s->id }}" {{ request('status_id') == $s->id ? 'selected' : '' }}>{{ $s->nama_status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.absensi.index') }}" data-ajax-reset class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div id="absensi-results" class="card">
    <div class="card-body">
        @if($absensi->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Masuk</th>
                            <th>Dzuhur</th>
                            <th>Pulang</th>
                            <th>Status</th>
                            <th>Skor Wajah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($absensi as $i => $item)
                            @php $slug = str_replace(' ', '-', strtolower($item->status->nama_status)); @endphp
                            <tr>
                                <td>{{ $absensi->firstItem() + $i }}</td>
                                <td><code>{{ $item->siswa->nisn }}</code></td>
                                <td class="fw-semibold">{{ $item->siswa->nama_lengkap }}</td>
                                <td>{{ $item->siswa->kelas->nama_kelas }}</td>
                                <td>{{ $item->jam_masuk ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') : '-' }}</td>
                                <td>{{ $item->jam_dzuhur ? \Carbon\Carbon::parse($item->jam_dzuhur)->format('H:i') : '-' }}</td>
                                <td>{{ $item->jam_pulang ? \Carbon\Carbon::parse($item->jam_pulang)->format('H:i') : '-' }}</td>
                                <td><span class="badge badge-status-{{ $slug }}">{{ $item->status->nama_status }}</span></td>
                                <td>{{ $item->confidence_score ? number_format($item->confidence_score * 100, 1) . '%' : '-' }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.absensi.edit', $item) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('admin.absensi.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus absensi ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $absensi->withQueryString()->links() }}</div>
        @else
            <p class="text-center text-muted py-4 mb-0">Belum ada data absensi untuk filter yang dipilih.</p>
        @endif
    </div>
</div>
@endsection
