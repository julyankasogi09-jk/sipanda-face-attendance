@extends('layouts.app')

@section('title', 'Detail Pengajuan Izin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="bi bi-file-earmark-text"></i> Detail Pengajuan Izin</h2>
    <a href="{{ route('admin.pengajuan-izin.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table table-bordered mb-4">
            <tr><th width="25%" class="bg-light">Siswa</th><td>{{ $pengajuanIzin->siswa->nama_lengkap }} ({{ $pengajuanIzin->siswa->kelas->nama_kelas }})</td></tr>
            <tr><th class="bg-light">Jenis</th><td>{{ $pengajuanIzin->status->nama_status }}</td></tr>
            <tr><th class="bg-light">Tanggal</th><td>{{ $pengajuanIzin->tanggal_mulai->format('d/m/Y') }} s/d {{ $pengajuanIzin->tanggal_selesai->format('d/m/Y') }}</td></tr>
            <tr><th class="bg-light">Alasan</th><td>{{ $pengajuanIzin->alasan }}</td></tr>
            <tr>
                <th class="bg-light">Lampiran</th>
                <td>
                    @if($pengajuanIzin->lampiran_surat)
                        <a href="{{ asset('storage/' . $pengajuanIzin->lampiran_surat) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat Lampiran</a>
                    @else - @endif
                </td>
            </tr>
            <tr><th class="bg-light">Status</th><td>{{ ucfirst($pengajuanIzin->status_persetujuan) }}</td></tr>
        </table>
        @if($pengajuanIzin->status_persetujuan === 'pending')
            <div class="d-flex gap-2">
                <form action="{{ route('admin.pengajuan-izin.approve', $pengajuanIzin) }}" method="POST">@csrf<button class="btn btn-success">Setujui</button></form>
                <form action="{{ route('admin.pengajuan-izin.reject', $pengajuanIzin) }}" method="POST">@csrf<button class="btn btn-danger">Tolak</button></form>
            </div>
        @endif
    </div>
</div>
@endsection
