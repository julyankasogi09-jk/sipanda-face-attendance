@extends('layouts.app')

@section('title', 'Tambah Kelas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Kelas</h2>
    <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.kelas.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Kelas <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kelas" class="form-control" value="{{ old('nama_kelas') }}" placeholder="Contoh: X TKJ 1" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Tingkat <span class="text-danger">*</span></label>
                    <select name="tingkat" class="form-select" required>
                        <option value="X" {{ old('tingkat') === 'X' ? 'selected' : '' }}>X</option>
                        <option value="XI" {{ old('tingkat') === 'XI' ? 'selected' : '' }}>XI</option>
                        <option value="XII" {{ old('tingkat') === 'XII' ? 'selected' : '' }}>XII</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Wali Kelas</label>
                    <select name="wali_kelas_id" class="form-select">
                        <option value="">-- Opsional --</option>
                        @foreach($waliList as $w)
                            <option value="{{ $w->id }}" {{ old('wali_kelas_id') == $w->id ? 'selected' : '' }}>{{ $w->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}">
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
