@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="bi bi-pencil"></i> Edit Kelas</h2>
    <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.kelas.update', $kelas) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Kelas <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kelas" class="form-control" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Tingkat <span class="text-danger">*</span></label>
                    <select name="tingkat" class="form-select" required>
                        @foreach(['X', 'XI', 'XII'] as $t)
                            <option value="{{ $t }}" {{ old('tingkat', $kelas->tingkat) === $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Wali Kelas</label>
                    <select name="wali_kelas_id" class="form-select">
                        <option value="">-- Tidak Ada --</option>
                        @foreach($waliList as $w)
                            <option value="{{ $w->id }}" {{ old('wali_kelas_id', $kelas->wali_kelas_id) == $w->id ? 'selected' : '' }}>{{ $w->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan', $kelas->keterangan) }}">
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
