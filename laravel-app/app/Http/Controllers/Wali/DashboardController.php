<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\PengajuanIzin;
use App\Models\Siswa;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $kelasIds = Kelas::where('wali_kelas_id', auth()->id())->pluck('id');
        $kelasDiampu = Kelas::whereIn('id', $kelasIds)->withCount('siswa')->get();
        $today = Carbon::today();

        $totalSiswa = Siswa::whereIn('kelas_id', $kelasIds)->where('is_active', true)->count();

        $absensiHariIni = Absensi::with(['siswa.kelas', 'status'])
            ->whereDate('tanggal', $today)
            ->whereHas('siswa', fn ($q) => $q->whereIn('kelas_id', $kelasIds))
            ->orderByDesc('updated_at')
            ->get();

        $hadirHariIni = $absensiHariIni->where('status.kode_status', 'H')->count();

        $izinPending = PengajuanIzin::where('status_persetujuan', 'pending')
            ->whereHas('siswa', fn ($q) => $q->whereIn('kelas_id', $kelasIds))
            ->count();

        return view('wali.dashboard', compact('kelasDiampu', 'totalSiswa', 'hadirHariIni', 'izinPending', 'absensiHariIni'));
    }
}
