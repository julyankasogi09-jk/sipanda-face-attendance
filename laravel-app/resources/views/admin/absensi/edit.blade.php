@extends('layouts.app')

@section('title', 'Edit Absensi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0"><i class="bi bi-pencil"></i> Edit Absensi</h2>
        <small class="text-muted">{{ $absensi->siswa->nama_lengkap }} ({{ $absensi->siswa->kelas->nama_kelas }}) — {{ $absensi->tanggal->format('d/m/Y') }}</small>
    </div>
    <a href="{{ route('admin.absensi.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.absensi.update', $absensi) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status_id" class="form-select" required>
                        @foreach($statusList as $st)
                            <option value="{{ $st->id }}" {{ old('status_id', $absensi->status_id) == $st->id ? 'selected' : '' }}>{{ $st->nama_status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Jam Masuk</label>
                    <input type="time" name="jam_masuk" class="form-control" value="{{ old('jam_masuk', $absensi->jam_masuk ? \Carbon\Carbon::parse($absensi->jam_masuk)->format('H:i') : '') }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Jam Dzuhur</label>
                    <input type="time" name="jam_dzuhur" class="form-control" value="{{ old('jam_dzuhur', $absensi->jam_dzuhur ? \Carbon\Carbon::parse($absensi->jam_dzuhur)->format('H:i') : '') }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Jam Pulang</label>
                    <input type="time" name="jam_pulang" class="form-control" value="{{ old('jam_pulang', $absensi->jam_pulang ? \Carbon\Carbon::parse($absensi->jam_pulang)->format('H:i') : '') }}">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan', $absensi->keterangan) }}">
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.absensi.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
