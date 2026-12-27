@extends('layouts.app')

@section('title', 'Input Absensi Manual')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="bi bi-plus-circle"></i> Input Absensi Manual</h2>
    <a href="{{ route('admin.absensi.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.absensi.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Siswa <span class="text-danger">*</span></label>
                    <select name="siswa_id" class="form-select" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswaList as $s)
                            <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} ({{ $s->kelas->nama_kelas }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                    <select name="status_id" class="form-select" required>
                        @foreach($statusList as $st)
                            <option value="{{ $st->id }}" {{ old('status_id') == $st->id ? 'selected' : '' }}>{{ $st->nama_status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Jam Masuk</label>
                    <input type="time" name="jam_masuk" class="form-control" value="{{ old('jam_masuk') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Jam Sholat Dzuhur</label>
                    <input type="time" name="jam_dzuhur" class="form-control" value="{{ old('jam_dzuhur') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Jam Pulang</label>
                    <input type="time" name="jam_pulang" class="form-control" value="{{ old('jam_pulang') }}">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}">
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.absensi.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
