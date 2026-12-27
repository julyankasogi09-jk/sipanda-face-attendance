@extends('layouts.app')

@section('title', 'Pengaturan Jam Absensi')

@section('content')
<div class="mb-4">
    <h2 class="mb-1"><i class="bi bi-clock"></i> Pengaturan Jam Absensi</h2>
    <p class="text-muted mb-0">Atur rentang waktu absen masuk dan absen pulang untuk Kiosk Scan Wajah</p>
</div>

@foreach($jadwal as $item)
<div class="card mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ $item->nama_pengaturan }}</h5>
        <span class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.jam-absensi.update', $item) }}" method="POST" class="row g-3 align-items-end">
            @csrf @method('PUT')
            <div class="col-md-2">
                <label class="form-label fw-semibold">Masuk Mulai</label>
                <input type="time" name="jam_masuk_mulai" class="form-control" value="{{ substr($item->jam_masuk_mulai, 0, 5) }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Masuk Selesai</label>
                <input type="time" name="jam_masuk_selesai" class="form-control" value="{{ substr($item->jam_masuk_selesai, 0, 5) }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Dzuhur Mulai</label>
                <input type="time" name="jam_dzuhur_mulai" class="form-control" value="{{ substr($item->jam_dzuhur_mulai ?? '11:45:00', 0, 5) }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Dzuhur Selesai</label>
                <input type="time" name="jam_dzuhur_selesai" class="form-control" value="{{ substr($item->jam_dzuhur_selesai ?? '13:30:00', 0, 5) }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Pulang Mulai</label>
                <input type="time" name="jam_pulang_mulai" class="form-control" value="{{ substr($item->jam_pulang_mulai, 0, 5) }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Pulang Selesai</label>
                <input type="time" name="jam_pulang_selesai" class="form-control" value="{{ substr($item->jam_pulang_selesai, 0, 5) }}" required>
            </div>
            <div class="col-12 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
