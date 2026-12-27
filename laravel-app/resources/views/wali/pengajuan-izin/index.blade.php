@extends('layouts.app')

@section('title', 'Izin & Sakit Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="bi bi-file-earmark-text"></i> Izin &amp; Sakit Siswa</h2>
    <a href="{{ route('wali.pengajuan-izin.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Input Izin / Sakit</a>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>No</th><th>Siswa</th><th>Kelas</th><th>Jenis</th><th>Tanggal</th><th>Alasan</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($pengajuan as $i => $item)
                        <tr>
                            <td>{{ $pengajuan->firstItem() + $i }}</td>
                            <td class="fw-semibold">{{ $item->siswa->nama_lengkap }}</td>
                            <td>{{ $item->siswa->kelas->nama_kelas }}</td>
                            <td><span class="badge badge-status-{{ strtolower($item->status->nama_status) }}">{{ $item->status->nama_status }}</span></td>
                            <td>{{ $item->tanggal_mulai->format('d/m/Y') }} - {{ $item->tanggal_selesai->format('d/m/Y') }}</td>
                            <td>{{ $item->alasan }}</td>
                            <td><span class="badge bg-success">{{ ucfirst($item->status_persetujuan) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data izin/sakit.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $pengajuan->links() }}</div>
    </div>
</div>
@endsection
