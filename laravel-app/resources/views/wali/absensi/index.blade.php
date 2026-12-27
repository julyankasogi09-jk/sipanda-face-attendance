@extends('layouts.app')

@section('title', 'Absensi Harian Kelas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="bi bi-calendar-check"></i> Absensi Harian Kelas</h2>
</div>
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('wali.absensi.index') }}" method="GET" data-ajax-filter="wali-absensi-results" class="row g-3 align-items-end">
            <div class="col-md-4"><label class="form-label fw-semibold">Tanggal</label><input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}"></div>
            <div class="col-md-2"><a href="{{ route('wali.absensi.index') }}" data-ajax-reset class="btn btn-outline-secondary w-100">Hari Ini</a></div>
        </form>
    </div>
</div>
<div id="wali-absensi-results" class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>No</th><th>Siswa</th><th>Kelas</th><th>Masuk</th><th>Dzuhur</th><th>Pulang</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($absensi as $i => $item)
                        @php $slug = str_replace(' ', '-', strtolower($item->status->nama_status)); @endphp
                        <tr>
                            <td>{{ $absensi->firstItem() + $i }}</td>
                            <td class="fw-semibold">{{ $item->siswa->nama_lengkap }}</td>
                            <td>{{ $item->siswa->kelas->nama_kelas }}</td>
                            <td>{{ $item->jam_masuk ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') : '-' }}</td>
                            <td>{{ $item->jam_dzuhur ? \Carbon\Carbon::parse($item->jam_dzuhur)->format('H:i') : '-' }}</td>
                            <td>{{ $item->jam_pulang ? \Carbon\Carbon::parse($item->jam_pulang)->format('H:i') : '-' }}</td>
                            <td><span class="badge badge-status-{{ $slug }}">{{ $item->status->nama_status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data absensi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $absensi->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
