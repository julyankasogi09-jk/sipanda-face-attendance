<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\JamAbsensi;
use App\Models\Siswa;
use App\Models\StatusKehadiran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class KioskController extends Controller
{
    public function index()
    {
        $jadwal = JamAbsensi::where('is_active', true)->first();
        return view('admin.kiosk.index', compact('jadwal'));
    }

    public function recognize(Request $request)
    {
        $request->validate([
            'image_base64' => 'required|string',
            'mode' => 'nullable|in:auto,masuk,dzuhur,pulang',
        ]);

        $mode = $request->input('mode', 'auto');

        $faceServiceUrl = rtrim(env('FACE_SERVICE_URL', 'http://127.0.0.1:8001'), '/');

        try {
            $response = Http::timeout(10)->post($faceServiceUrl . '/api/face/recognize', [
                'image_base64' => $request->input('image_base64'),
            ]);

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'face_detected' => false,
                    'message' => $response->json('detail') ?? 'Gagal menghubungi layanan pengenalan wajah.',
                ], 500);
            }

            $result = $response->json();

            if (!($result['face_detected'] ?? false)) {
                return response()->json([
                    'success' => false,
                    'face_detected' => false,
                    'matched' => false,
                    'message' => 'Menunggu wajah siswa...',
                ]);
            }

            if (!($result['matched'] ?? false)) {
                return response()->json([
                    'success' => false,
                    'face_detected' => true,
                    'matched' => false,
                    'confidence_score' => $result['confidence_score'] ?? 0,
                    'message' => 'Wajah tidak dikenali di database.',
                ]);
            }

            $siswa = Siswa::with('kelas')->find($result['siswa_id']);
            if (!$siswa) {
                return response()->json([
                    'success' => false,
                    'face_detected' => true,
                    'matched' => false,
                    'message' => 'Data siswa tidak ditemukan.',
                ]);
            }

            $now = Carbon::now();
            $today = Carbon::today();
            $jadwal = JamAbsensi::where('is_active', true)->first();

            $absensi = Absensi::where('siswa_id', $siswa->id)
                ->whereDate('tanggal', $today)
                ->first();

            $statusHadir = StatusKehadiran::where('kode_status', 'H')->first();
            $score = $result['confidence_score'] ?? null;

            $isDzuhurWindow = false;
            if ($jadwal && $jadwal->jam_dzuhur_mulai && $jadwal->jam_dzuhur_selesai) {
                $dzuhurMulai = Carbon::parse($today->format('Y-m-d') . ' ' . $jadwal->jam_dzuhur_mulai);
                $dzuhurSelesai = Carbon::parse($today->format('Y-m-d') . ' ' . $jadwal->jam_dzuhur_selesai);
                $isDzuhurWindow = $now->between($dzuhurMulai, $dzuhurSelesai);
            }

            // Mode Sholat Dzuhur (dipilih manual atau otomatis masuk rentang jam dzuhur)
            if ($mode === 'dzuhur' || ($mode === 'auto' && $isDzuhurWindow)) {
                if ($absensi && $absensi->jam_dzuhur) {
                    return response()->json([
                        'success' => true,
                        'face_detected' => true,
                        'matched' => true,
                        'recorded' => false,
                        'type' => 'sudah_ada',
                        'siswa' => [
                            'nama_lengkap' => $siswa->nama_lengkap,
                            'nisn' => $siswa->nisn,
                            'kelas' => $siswa->kelas->nama_kelas,
                        ],
                        'jam' => Carbon::parse($absensi->jam_dzuhur)->format('H:i'),
                        'confidence_score' => $score,
                        'message' => 'Data absensi Sholat Dzuhur hari ini sudah ada.',
                    ]);
                }

                if (!$absensi) {
                    $absensi = Absensi::create([
                        'siswa_id' => $siswa->id,
                        'status_id' => $statusHadir->id,
                        'tanggal' => $today,
                        'jam_dzuhur' => $now->format('H:i:s'),
                        'confidence_score' => $score,
                        'keterangan' => 'Scan wajah Sholat Dzuhur (Kiosk)',
                    ]);
                } else {
                    $absensi->update([
                        'jam_dzuhur' => $now->format('H:i:s'),
                        'confidence_score' => $score,
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'face_detected' => true,
                    'matched' => true,
                    'recorded' => true,
                    'type' => 'dzuhur',
                    'siswa' => [
                        'nama_lengkap' => $siswa->nama_lengkap,
                        'nisn' => $siswa->nisn,
                        'kelas' => $siswa->kelas->nama_kelas,
                    ],
                    'jam' => $now->format('H:i'),
                    'confidence_score' => $score,
                    'message' => 'Absen Sholat Dzuhur Berhasil!',
                ]);
            }

            // Mode Pulang eksplisit
            if ($mode === 'pulang') {
                if ($absensi && $absensi->jam_pulang) {
                    return response()->json([
                        'success' => true,
                        'face_detected' => true,
                        'matched' => true,
                        'recorded' => false,
                        'type' => 'sudah_ada',
                        'siswa' => [
                            'nama_lengkap' => $siswa->nama_lengkap,
                            'nisn' => $siswa->nisn,
                            'kelas' => $siswa->kelas->nama_kelas,
                        ],
                        'jam' => Carbon::parse($absensi->jam_pulang)->format('H:i'),
                        'confidence_score' => $score,
                        'message' => 'Data absensi pulang hari ini sudah ada.',
                    ]);
                }

                if (!$absensi) {
                    $absensi = Absensi::create([
                        'siswa_id' => $siswa->id,
                        'status_id' => $statusHadir->id,
                        'tanggal' => $today,
                        'jam_pulang' => $now->format('H:i:s'),
                        'confidence_score' => $score,
                        'keterangan' => 'Scan wajah pulang (Kiosk)',
                    ]);
                } else {
                    $absensi->update([
                        'jam_pulang' => $now->format('H:i:s'),
                        'confidence_score' => $score,
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'face_detected' => true,
                    'matched' => true,
                    'recorded' => true,
                    'type' => 'pulang',
                    'siswa' => [
                        'nama_lengkap' => $siswa->nama_lengkap,
                        'nisn' => $siswa->nisn,
                        'kelas' => $siswa->kelas->nama_kelas,
                    ],
                    'jam' => $now->format('H:i'),
                    'confidence_score' => $score,
                    'message' => 'Absen Pulang Berhasil!',
                ]);
            }

            // Scan ke-1 hari ini (Mode Auto / Masuk): langsung catat Absen Masuk
            if (!$absensi) {
                $absensi = Absensi::create([
                    'siswa_id' => $siswa->id,
                    'status_id' => $statusHadir->id,
                    'tanggal' => $today,
                    'jam_masuk' => $now->format('H:i:s'),
                    'confidence_score' => $score,
                    'keterangan' => 'Scan wajah masuk (Kiosk)',
                ]);

                return response()->json([
                    'success' => true,
                    'face_detected' => true,
                    'matched' => true,
                    'recorded' => true,
                    'type' => 'masuk',
                    'siswa' => [
                        'nama_lengkap' => $siswa->nama_lengkap,
                        'nisn' => $siswa->nisn,
                        'kelas' => $siswa->kelas->nama_kelas,
                    ],
                    'jam' => $now->format('H:i'),
                    'confidence_score' => $score,
                    'message' => 'Absen Masuk Berhasil!',
                ]);
            }

            // Jika masuk rentang jam pulang & jeda minimal 30 menit dari jam masuk, catat jam pulang
            if ($jadwal && $absensi->jam_masuk && !$absensi->jam_pulang) {
                $pulangMulai = Carbon::parse($today->format('Y-m-d') . ' ' . $jadwal->jam_pulang_mulai);
                $pulangSelesai = Carbon::parse($today->format('Y-m-d') . ' ' . $jadwal->jam_pulang_selesai);
                $jamMasukTime = Carbon::parse($today->format('Y-m-d') . ' ' . $absensi->jam_masuk);

                if ($now->between($pulangMulai, $pulangSelesai) && $jamMasukTime->diffInMinutes($now) >= 30) {
                    $absensi->update([
                        'jam_pulang' => $now->format('H:i:s'),
                        'confidence_score' => $score,
                        'keterangan' => 'Scan wajah masuk & pulang (Kiosk)',
                    ]);

                    return response()->json([
                        'success' => true,
                        'face_detected' => true,
                        'matched' => true,
                        'recorded' => true,
                        'type' => 'pulang',
                        'siswa' => [
                            'nama_lengkap' => $siswa->nama_lengkap,
                            'nisn' => $siswa->nisn,
                            'kelas' => $siswa->kelas->nama_kelas,
                        ],
                        'jam' => $now->format('H:i'),
                        'confidence_score' => $score,
                        'message' => 'Absen Pulang Berhasil!',
                    ]);
                }
            }

            // Scan ke-2 / sudah ada data absensi hari ini
            return response()->json([
                'success' => true,
                'face_detected' => true,
                'matched' => true,
                'recorded' => false,
                'type' => 'sudah_ada',
                'siswa' => [
                    'nama_lengkap' => $siswa->nama_lengkap,
                    'nisn' => $siswa->nisn,
                    'kelas' => $siswa->kelas->nama_kelas,
                ],
                'jam' => $absensi->jam_pulang
                    ? Carbon::parse($absensi->jam_pulang)->format('H:i')
                    : ($absensi->jam_masuk ? Carbon::parse($absensi->jam_masuk)->format('H:i') : null),
                'confidence_score' => $score,
                'message' => 'Data absensi hari ini sudah ada.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Layanan Face Recognition Python tidak aktif di ' . $faceServiceUrl,
            ], 503);
        }
    }
}
