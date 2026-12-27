@extends('layouts.app')

@section('title', 'Registrasi Wajah Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-person-bounding-box"></i> Registrasi Wajah Siswa</h2>
        <p class="text-muted mb-0"><strong>{{ $siswa->nama_lengkap }}</strong> ({{ $siswa->kelas->nama_kelas }} — NISN: {{ $siswa->nisn }})</p>
    </div>
    <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header bg-white"><h5 class="mb-0">Ambil Sampel via Webcam</h5></div>
            <div class="card-body text-center">
                <div class="bg-dark rounded overflow-hidden mb-3" style="aspect-ratio: 4/3;">
                    <video id="enroll-video" autoplay playsinline muted class="w-100 h-100" style="object-fit: cover;"></video>
                    <canvas id="enroll-canvas" class="d-none"></canvas>
                </div>
                <button type="button" id="btn-capture" class="btn btn-primary w-100">
                    <i class="bi bi-camera-fill"></i> Ambil &amp; Simpan Sampel Wajah
                </button>
                <div id="enroll-status" class="mt-3"></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white"><h5 class="mb-0">Atau Upload Pasfoto</h5></div>
            <div class="card-body">
                <form action="{{ route('admin.siswa.face.store', $siswa) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png" required>
                        <div class="form-text">Pastikan foto hanya memuat 1 wajah menghadap depan dengan cahaya jelas.</div>
                    </div>
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="bi bi-upload"></i> Upload &amp; Ekstrak Wajah
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Sampel Wajah Terdaftar ({{ $siswa->faceProfiles->count() }})</h5>
                <span class="badge bg-info">Disarankan 2–3 sampel</span>
            </div>
            <div class="card-body">
                @if($siswa->faceProfiles->count() > 0)
                    <div class="row g-3">
                        @foreach($siswa->faceProfiles as $idx => $fp)
                            <div class="col-6">
                                <div class="border rounded p-2 text-center">
                                    @if($fp->foto_referensi)
                                        <img src="{{ asset('storage/' . $fp->foto_referensi) }}" alt="Wajah {{ $idx + 1 }}" class="img-fluid rounded mb-2" style="height: 150px; object-fit: cover;">
                                    @endif
                                    <div class="small text-muted mb-2">Sampel #{{ $idx + 1 }}</div>
                                    <form action="{{ route('admin.siswa.face.destroy', [$siswa, $fp]) }}" method="POST" onsubmit="return confirm('Hapus sampel wajah ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger w-100"><i class="bi bi-trash"></i> Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center py-5 mb-0">Belum ada sampel wajah terdaftar untuk siswa ini.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {
    const video = document.getElementById('enroll-video');
    const canvas = document.getElementById('enroll-canvas');
    const btnCapture = document.getElementById('btn-capture');
    const statusEl = document.getElementById('enroll-status');

    try {
        const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } }, audio: false });
        video.srcObject = stream;
    } catch (err) {
        statusEl.innerHTML = '<div class="alert alert-warning small">Webcam tidak tersedia: ' + err.message + '. Gunakan form upload foto di bawah.</div>';
        btnCapture.disabled = true;
    }

    btnCapture.addEventListener('click', async function () {
        btnCapture.disabled = true;
        statusEl.innerHTML = '<div class="spinner-border spinner-border-sm text-primary"></div> Mengekstrak wajah dengan InsightFace...';

        canvas.width = video.videoWidth || 640;
        canvas.height = video.videoHeight || 480;
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);

        try {
            const res = await fetch("{{ route('admin.siswa.face.store', $siswa) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ image_base64: canvas.toDataURL('image/jpeg', 0.9) })
            });
            const data = await res.json();
            if (data.success) {
                statusEl.innerHTML = '<div class="alert alert-success small">' + data.message + '</div>';
                setTimeout(() => location.reload(), 800);
            } else {
                statusEl.innerHTML = '<div class="alert alert-danger small">' + (data.message || 'Gagal mendaftarkan wajah.') + '</div>';
                btnCapture.disabled = false;
            }
        } catch (err) {
            statusEl.innerHTML = '<div class="alert alert-danger small">Error: ' + err.message + '</div>';
            btnCapture.disabled = false;
        }
    });
});
</script>
@endpush
