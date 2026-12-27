<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $kelasIds = Kelas::where('wali_kelas_id', auth()->id())->pluck('id');
        $tanggal = $request->input('tanggal', Carbon::today()->format('Y-m-d'));

        $absensi = Absensi::with(['siswa.kelas', 'status'])
            ->whereDate('tanggal', $tanggal)
            ->whereHas('siswa', fn ($q) => $q->whereIn('kelas_id', $kelasIds))
            ->orderBy('jam_masuk')
            ->paginate(25);

        return view('wali.absensi.index', compact('absensi', 'tanggal'));
    }

    public function rekap(Request $request)
    {
        $kelasIds = Kelas::where('wali_kelas_id', auth()->id())->pluck('id');
        $bulan = $request->input('bulan', Carbon::now()->format('Y-m'));
        [$tahun, $bulanAngka] = explode('-', $bulan);

        $rekapitulasi = Siswa::with('kelas')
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
            ->whereIn('siswa.kelas_id', $kelasIds)
            ->where('siswa.is_active', true)
            ->groupBy('siswa.id', 'siswa.kelas_id', 'siswa.nisn', 'siswa.nama_lengkap')
            ->orderBy('siswa.nama_lengkap')
            ->get();

        if ($request->input('export') === 'pdf') {
            $namaBulan = Carbon::createFromFormat('Y-m', $bulan)->locale('id')->translatedFormat('F Y');
            $pdf = Pdf::loadView('admin.laporan.bulanan-pdf', compact('rekapitulasi', 'bulan', 'namaBulan'));
            return $pdf->download('rekap-kelas-' . $bulan . '.pdf');
        }

        return view('wali.absensi.rekap', compact('rekapitulasi', 'bulan'));
    }
}
