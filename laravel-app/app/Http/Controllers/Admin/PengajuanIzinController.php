<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\PengajuanIzin;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanIzinController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanIzin::with(['siswa.kelas', 'status', 'verifikator']);

        if ($request->filled('status_persetujuan')) {
            $query->where('status_persetujuan', $request->status_persetujuan);
        }

        $pengajuan = $query->orderByDesc('created_at')->paginate(15);

        return view('admin.pengajuan-izin.index', compact('pengajuan'));
    }

    public function show(PengajuanIzin $pengajuanIzin)
    {
        $pengajuanIzin->load(['siswa.kelas', 'status', 'verifikator']);
        return view('admin.pengajuan-izin.show', compact('pengajuanIzin'));
    }

    public function approve(PengajuanIzin $pengajuanIzin)
    {
        if ($pengajuanIzin->status_persetujuan !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        DB::beginTransaction();
        try {
            $pengajuanIzin->update([
                'status_persetujuan' => 'disetujui',
                'diverifikasi_oleh' => auth()->id(),
            ]);

            $period = CarbonPeriod::create($pengajuanIzin->tanggal_mulai, $pengajuanIzin->tanggal_selesai);
            foreach ($period as $date) {
                Absensi::updateOrCreate(
                    [
                        'siswa_id' => $pengajuanIzin->siswa_id,
                        'tanggal' => $date->format('Y-m-d'),
                    ],
                    [
                        'status_id' => $pengajuanIzin->status_id,
                        'keterangan' => 'Izin disetujui: ' . $pengajuanIzin->alasan,
                    ]
                );
            }

            DB::commit();
            return back()->with('success', 'Pengajuan izin disetujui dan absensi otomatis diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui pengajuan: ' . $e->getMessage());
        }
    }

    public function reject(PengajuanIzin $pengajuanIzin)
    {
        if ($pengajuanIzin->status_persetujuan !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $pengajuanIzin->update([
            'status_persetujuan' => 'ditolak',
            'diverifikasi_oleh' => auth()->id(),
        ]);

        return back()->with('success', 'Pengajuan izin ditolak.');
    }
}
