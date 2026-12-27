<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        return view('admin.laporan.index');
    }

    public function harian(Request $request)
    {
        $tanggal = $request->input('tanggal', Carbon::today()->format('Y-m-d'));
        $kelasId = $request->input('kelas_id');

        $query = Absensi::with(['siswa.kelas', 'status'])->whereDate('tanggal', $tanggal);
        if ($kelasId) {
            $query->whereHas('siswa', fn ($q) => $q->where('kelas_id', $kelasId));
        }

        $absensi = $query->orderBy('jam_masuk')->get();
        $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();

        $stats = [
            'hadir' => $absensi->where('status.kode_status', 'H')->count(),
            'izin' => $absensi->where('status.kode_status', 'I')->count(),
            'sakit' => $absensi->where('status.kode_status', 'S')->count(),
            'tidak_hadir' => $absensi->where('status.kode_status', 'A')->count(),
        ];

        if ($request->input('export') === 'pdf') {
            $pdf = Pdf::loadView('admin.laporan.harian-pdf', compact('absensi', 'tanggal', 'stats'));
            return $pdf->download('laporan-harian-smkn1-trimurjo-' . $tanggal . '.pdf');
        }

        return view('admin.laporan.harian', compact('absensi', 'tanggal', 'stats', 'kelasList', 'kelasId'));
    }

    public function bulanan(Request $request)
    {
        $bulan = $request->input('bulan', Carbon::now()->format('Y-m'));
        $kelasId = $request->input('kelas_id');
        [$tahun, $bulanAngka] = explode('-', $bulan);

        $query = Siswa::with('kelas')
            ->select('siswa.id', 'siswa.kelas_id', 'siswa.nisn', 'siswa.nama_lengkap')
            ->selectRaw('
                COUNT(CASE WHEN sk.kode_status = "H" THEN 1 END) as total_hadir,
                COUNT(a.jam_dzuhur) as total_dzuhur,
                COUNT(CASE WHEN sk.kode_status = "I" THEN 1 END) as total_izin,
                COUNT(CASE WHEN sk.kode_status = "S" THEN 1 END) as total_sakit,
                COUNT(CASE WHEN sk.kode_status = "A" THEN 1 END) as total_tidak_hadir
            ')
            ->leftJoin('absensi as a', function ($join) use ($tahun, $bulanAngka) {
                $join->on('siswa.id', '=', 'a.siswa_id')
                    ->whereYear('a.tanggal', $tahun)
                    ->whereMonth('a.tanggal', $bulanAngka);
            })
            ->leftJoin('status_kehadiran as sk', 'a.status_id', '=', 'sk.id')
            ->where('siswa.is_active', true)
            ->groupBy('siswa.id', 'siswa.kelas_id', 'siswa.nisn', 'siswa.nama_lengkap');

        if ($kelasId) {
            $query->where('siswa.kelas_id', $kelasId);
        }

        $rekapitulasi = $query->orderBy('siswa.nama_lengkap')->get();
        $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();

        if ($request->input('export') === 'pdf') {
            $namaBulan = Carbon::createFromFormat('Y-m', $bulan)->locale('id')->translatedFormat('F Y');
            $pdf = Pdf::loadView('admin.laporan.bulanan-pdf', compact('rekapitulasi', 'bulan', 'namaBulan'));
            return $pdf->download('laporan-bulanan-smkn1-trimurjo-' . $bulan . '.pdf');
        }

        return view('admin.laporan.bulanan', compact('rekapitulasi', 'bulan', 'kelasList', 'kelasId'));
    }
}
