@extends('layouts.app')

@section('title', 'Input Izin / Sakit Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="bi bi-plus-circle"></i> Input Izin / Sakit Siswa</h2>
    <a href="{{ route('wali.pengajuan-izin.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('wali.pengajuan-izin.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Siswa <span class="text-danger">*</span></label>
                    <select name="siswa_id" class="form-select" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswaList as $s)
                            <option value="{{ $s->id }}">{{ $s->nama_lengkap }} ({{ $s->kelas->nama_kelas }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Jenis <span class="text-danger">*</span></label>
                    <select name="status_id" class="form-select" required>
                        @foreach($statusList as $st)
                            <option value="{{ $st->id }}">{{ $st->nama_status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_mulai" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tanggal Selesai <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_selesai" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">Alasan <span class="text-danger">*</span></label>
                    <textarea name="alasan" rows="3" class="form-control" required></textarea>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">Lampiran Surat (Opsional)</label>
                    <input type="file" name="lampiran_surat" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('wali.pengajuan-izin.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
