<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\FaceProfile;
use App\Models\Kelas;
use App\Models\PengajuanIzin;
use App\Models\Siswa;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $stats = [
            'total_siswa' => Siswa::where('is_active', true)->count(),
            'total_kelas' => Kelas::count(),
            'wajah_terdaftar' => FaceProfile::where('is_active', true)->distinct('siswa_id')->count('siswa_id'),
            'hadir_hari_ini' => Absensi::whereDate('tanggal', $today)
                ->whereHas('status', fn ($q) => $q->where('kode_status', 'H'))
                ->count(),
            'izin_pending' => PengajuanIzin::where('status_persetujuan', 'pending')->count(),
        ];

        $absensiHariIni = Absensi::with(['siswa.kelas', 'status'])
            ->whereDate('tanggal', $today)
            ->orderByDesc('updated_at')
            ->limit(15)
            ->get();

        $izinPending = PengajuanIzin::with(['siswa.kelas', 'status'])
            ->where('status_persetujuan', 'pending')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'absensiHariIni', 'izinPending'));
    }
}
