@extends('layouts.app')

@section('title', 'Kiosk Scan Wajah')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start align-items-md-center gap-2 mb-3">
    <div>
        <h2 class="mb-1">Kiosk Scan Wajah</h2>
        <p class="text-muted mb-0 small">Pengenalan otomatis seluruh siswa aktif tanpa perlu memilih kelas.</p>
    </div>
    @if($jadwal)
        <div class="badge bg-dark px-3 py-2 tabular-nums">
            Masuk {{ substr($jadwal->jam_masuk_mulai, 0, 5) }}–{{ substr($jadwal->jam_masuk_selesai, 0, 5) }}
            &middot; Dzuhur {{ substr($jadwal->jam_dzuhur_mulai ?? '11:45', 0, 5) }}–{{ substr($jadwal->jam_dzuhur_selesai ?? '13:30', 0, 5) }}
            &middot; Pulang {{ substr($jadwal->jam_pulang_mulai, 0, 5) }}–{{ substr($jadwal->jam_pulang_selesai, 0, 5) }}
        </div>
    @endif
</div>

<!-- Mode Scan (responsive scrollable on Android) -->
<div class="card mb-3">
    <div class="card-body py-2 px-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span class="small fw-semibold text-muted">Mode Scan</span>
        <div class="d-flex flex-wrap gap-1" role="group" id="mode-selector">
            <input type="radio" class="btn-check" name="scan_mode" id="mode-auto" value="auto" checked>
            <label class="btn btn-sm btn-outline-primary" for="mode-auto">Otomatis</label>

            <input type="radio" class="btn-check" name="scan_mode" id="mode-masuk" value="masuk">
            <label class="btn btn-sm btn-outline-secondary" for="mode-masuk">Masuk</label>

            <input type="radio" class="btn-check" name="scan_mode" id="mode-dzuhur" value="dzuhur">
            <label class="btn btn-sm btn-outline-secondary" for="mode-dzuhur">Sholat Dzuhur</label>

            <input type="radio" class="btn-check" name="scan_mode" id="mode-pulang" value="pulang">
            <label class="btn btn-sm btn-outline-secondary" for="mode-pulang">Pulang</label>
        </div>
    </div>
</div>

<div class="row g-3 g-md-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-3">
                <div class="position-relative bg-dark rounded-3 overflow-hidden mb-3" style="aspect-ratio: 4/3; border: 1px solid #CDD4CF;">
                    <video id="kiosk-video" autoplay playsinline muted class="w-100 h-100" style="object-fit: cover;"></video>
                    <canvas id="kiosk-canvas" class="d-none"></canvas>
                </div>

                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <button type="button" id="btn-toggle-scan" class="btn btn-primary flex-fill flex-sm-grow-0">
                        <i class="bi bi-play-fill"></i> Mulai Scan Otomatis
                    </button>
                    <button type="button" id="btn-scan-once" class="btn btn-outline-secondary flex-fill flex-sm-grow-0">
                        <i class="bi bi-camera"></i> Scan Sekali
                    </button>
                </div>
                <div id="camera-status" class="small text-muted text-center mt-2">Menyiapkan kamera webcam...</div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">
                <h5>Hasil Pengenalan</h5>
            </div>
            <div class="card-body d-flex flex-column">
                <div id="result-box" class="text-center py-4 text-muted">
                    <i class="bi bi-person-bounding-box" style="font-size: 2.5rem; opacity: 0.5;"></i>
                    <p class="mt-2 mb-0 small">Arahkan wajah siswa menghadap kamera dengan cahaya cukup.</p>
                </div>

                <hr class="my-3">
                <div class="text-muted small fw-semibold mb-2">Log Sesi Ini</div>
                <ul id="scan-log" class="list-group list-group-flush small" style="max-height: 220px; overflow-y: auto;"></ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {
    const video = document.getElementById('kiosk-video');
    const canvas = document.getElementById('kiosk-canvas');
    const statusEl = document.getElementById('camera-status');
    const resultBox = document.getElementById('result-box');
    const scanLog = document.getElementById('scan-log');
    const btnToggle = document.getElementById('btn-toggle-scan');
    const btnOnce = document.getElementById('btn-scan-once');

    let isRunning = false;
    let isBusy = false;
    let timer = null;
    const cooldownMap = new Map();

    let audioCtx = null;
    let lastErrorSoundAt = 0;

    function getAudioCtx() {
        if (!audioCtx) {
            audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        }
        if (audioCtx.state === 'suspended') {
            audioCtx.resume().catch(() => {});
        }
        return audioCtx;
    }

    function playTone(ctx, freq, startOffset, duration, type = 'triangle', volume = 0.9) {
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = type;
        osc.frequency.setValueAtTime(freq, ctx.currentTime + startOffset);

        gain.gain.setValueAtTime(0.001, ctx.currentTime + startOffset);
        gain.gain.linearRampToValueAtTime(volume, ctx.currentTime + startOffset + 0.015);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + startOffset + duration);

        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start(ctx.currentTime + startOffset);
        osc.stop(ctx.currentTime + startOffset + duration + 0.02);
    }

    function playSound(kind) {
        try {
            const ctx = getAudioCtx();
            if (kind === 'success') {
                // Loud bright double chime (audible to student)
                playTone(ctx, 880, 0, 0.18, 'triangle', 0.95);
                playTone(ctx, 1318.5, 0.13, 0.34, 'triangle', 1.0);
                playTone(ctx, 1318.5, 0.13, 0.28, 'sine', 0.7);
            } else if (kind === 'info') {
                // Distinct short tone when attendance is already recorded
                playTone(ctx, 620, 0, 0.14, 'triangle', 0.65);
                playTone(ctx, 520, 0.16, 0.18, 'triangle', 0.65);
            } else if (kind === 'error') {
                // Loud unmistakable error buzzer (2 low sawtooth pulses)
                playTone(ctx, 230, 0, 0.22, 'sawtooth', 0.85);
                playTone(ctx, 180, 0.25, 0.34, 'sawtooth', 0.9);
            }
        } catch (e) {}
    }

    try {
        const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } }, audio: false });
        video.srcObject = stream;
        statusEl.textContent = 'Kamera aktif dan siap digunakan.';
    } catch (err) {
        statusEl.innerHTML = '<span class="text-danger">Gagal mengakses webcam: ' + err.message + '</span>';
        return;
    }

    async function captureAndRecognize() {
        if (isBusy || video.readyState < 2) return;
        isBusy = true;

        // Resize frame to max 480px width for faster upload & recognition
        const vw = video.videoWidth || 640;
        const vh = video.videoHeight || 480;
        const scale = Math.min(1, 480 / vw);
        canvas.width = Math.round(vw * scale);
        canvas.height = Math.round(vh * scale);
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
        const imageBase64 = canvas.toDataURL('image/jpeg', 0.72);
        const selectedMode = document.querySelector('input[name="scan_mode"]:checked')?.value || 'auto';

        try {
            const res = await fetch("{{ route('admin.kiosk.recognize') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ image_base64: imageBase64, mode: selectedMode })
            });

            const data = await res.json();

            if (!data.face_detected) {
                resultBox.innerHTML = `
                    <div class="text-muted py-3">
                        <i class="bi bi-person-bounding-box" style="font-size: 2.5rem; opacity: 0.45;"></i>
                        <p class="mt-2 mb-0 small">${data.message}</p>
                    </div>`;
            } else if (!data.matched) {
                const nowMs = Date.now();
                if (nowMs - lastErrorSoundAt > 3500) {
                    lastErrorSoundAt = nowMs;
                    playSound('error');
                }
                resultBox.innerHTML = `
                    <div class="alert alert-danger mb-0">
                        <div class="fw-semibold"><i class="bi bi-x-circle-fill me-1"></i>Wajah Tidak Dikenali</div>
                        <div class="small mt-1">${data.message}</div>
                    </div>`;
            } else {
                const siswaKey = data.siswa.nisn + '_' + (data.type || selectedMode);
                const nowMs = Date.now();
                const inCooldown = cooldownMap.has(siswaKey) && (nowMs - cooldownMap.get(siswaKey) < 15000);

                if (data.recorded && !inCooldown) {
                    cooldownMap.set(siswaKey, nowMs);
                    playSound('success');
                    const li = document.createElement('li');
                    li.className = 'list-group-item d-flex justify-content-between align-items-center px-0';
                    li.innerHTML = `<span class="text-truncate me-2"><strong>${data.siswa.nama_lengkap}</strong> <span class="text-muted">(${data.siswa.kelas})</span></span><span class="badge bg-success tabular-nums flex-shrink-0">${(data.type || '').toUpperCase()} ${data.jam}</span>`;
                    scanLog.prepend(li);
                } else if (!data.recorded && !inCooldown) {
                    cooldownMap.set(siswaKey, nowMs);
                    playSound(data.success ? 'info' : 'error');
                }

                const alertClass = data.success ? 'alert-success' : 'alert-info';
                resultBox.innerHTML = `
                    <div class="alert ${alertClass} mb-0 text-start">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                            <strong class="fs-6 text-truncate">${data.siswa.nama_lengkap}</strong>
                            <span class="badge bg-dark flex-shrink-0">${data.siswa.kelas}</span>
                        </div>
                        <div class="small mb-2 tabular-nums">NISN: ${data.siswa.nisn} &middot; Kemiripan: ${(Number(data.confidence_score || 0) * 100).toFixed(1)}%</div>
                        <div class="fw-semibold small"><i class="bi bi-check-circle-fill me-1"></i>${data.message} ${data.jam ? '(' + data.jam + ' WIB)' : ''}</div>
                    </div>`;
            }
        } catch (err) {
            resultBox.innerHTML = `<div class="alert alert-danger mb-0 small">Error koneksi: ${err.message}</div>`;
        } finally {
            isBusy = false;
            if (isRunning) {
                timer = setTimeout(captureAndRecognize, 250);
            }
        }
    }

    btnToggle.addEventListener('click', function () {
        getAudioCtx(); // Unlock audio on user gesture
        if (isRunning) {
            clearTimeout(timer);
            isRunning = false;
            btnToggle.innerHTML = '<i class="bi bi-play-fill"></i> Mulai Scan Otomatis';
            btnToggle.className = 'btn btn-primary flex-fill flex-sm-grow-0';
            statusEl.textContent = 'Scan otomatis dijeda.';
        } else {
            isRunning = true;
            btnToggle.innerHTML = '<i class="bi bi-pause-fill"></i> Hentikan Scan';
            btnToggle.className = 'btn btn-warning flex-fill flex-sm-grow-0';
            statusEl.textContent = 'Scan otomatis aktif (mode cepat ~0,25 detik)...';
            captureAndRecognize();
        }
    });

    btnOnce.addEventListener('click', function () {
        getAudioCtx(); // Unlock audio on user gesture
        captureAndRecognize();
    });
});
</script>
@endpush
