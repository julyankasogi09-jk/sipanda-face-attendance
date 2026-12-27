@extends('layouts.app')

@section('title', 'Pengajuan Izin & Sakit')

@section('content')
<div class="mb-4">
    <h2 class="mb-1"><i class="bi bi-file-earmark-text"></i> Pengajuan Izin &amp; Sakit Siswa</h2>
    <p class="text-muted mb-0">Verifikasi permohonan izin atau sakit siswa</p>
</div>
<div class="card">
    <div class="card-body">
        @if($pengajuan->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengajuan as $i => $item)
                            <tr>
                                <td>{{ $pengajuan->firstItem() + $i }}</td>
                                <td class="fw-semibold">{{ $item->siswa->nama_lengkap }}</td>
                                <td>{{ $item->siswa->kelas->nama_kelas }}</td>
                                <td><span class="badge badge-status-{{ strtolower($item->status->nama_status) }}">{{ $item->status->nama_status }}</span></td>
                                <td>{{ $item->tanggal_mulai->format('d/m/Y') }} - {{ $item->tanggal_selesai->format('d/m/Y') }}</td>
                                <td>
                                    @if($item->status_persetujuan === 'pending') <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif($item->status_persetujuan === 'disetujui') <span class="badge bg-success">Disetujui</span>
                                    @else <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.pengajuan-izin.show', $item) }}" class="btn btn-sm btn-info text-white"><i class="bi bi-eye"></i></a>
                                        @if($item->status_persetujuan === 'pending')
                                            <form action="{{ route('admin.pengajuan-izin.approve', $item) }}" method="POST">@csrf<button class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i></button></form>
                                            <form action="{{ route('admin.pengajuan-izin.reject', $item) }}" method="POST">@csrf<button class="btn btn-sm btn-danger"><i class="bi bi-x-lg"></i></button></form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $pengajuan->links() }}</div>
        @else
            <p class="text-center text-muted py-4 mb-0">Belum ada pengajuan izin.</p>
        @endif
    </div>
</div>
@endsection
