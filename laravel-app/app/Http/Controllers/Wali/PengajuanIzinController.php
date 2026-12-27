<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\PengajuanIzin;
use App\Models\Siswa;
use App\Models\StatusKehadiran;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanIzinController extends Controller
{
    public function index()
    {
        $kelasIds = Kelas::where('wali_kelas_id', auth()->id())->pluck('id');
        $pengajuan = PengajuanIzin::with(['siswa.kelas', 'status'])
            ->whereHas('siswa', fn ($q) => $q->whereIn('kelas_id', $kelasIds))
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('wali.pengajuan-izin.index', compact('pengajuan'));
    }

    public function create()
    {
        $kelasIds = Kelas::where('wali_kelas_id', auth()->id())->pluck('id');
        $siswaList = Siswa::with('kelas')
            ->whereIn('kelas_id', $kelasIds)
            ->where('is_active', true)
            ->orderBy('nama_lengkap')
            ->get();
        $statusList = StatusKehadiran::whereIn('kode_status', ['I', 'S'])->get();

        return view('wali.pengajuan-izin.create', compact('siswaList', 'statusList'));
    }

    public function store(Request $request)
    {
        $kelasIds = Kelas::where('wali_kelas_id', auth()->id())->pluck('id');

        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'status_id' => 'required|exists:status_kehadiran,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string',
            'lampiran_surat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $siswa = Siswa::whereIn('kelas_id', $kelasIds)->findOrFail($validated['siswa_id']);

        if ($request->hasFile('lampiran_surat')) {
            $file = $request->file('lampiran_surat');
            $filename = 'izin_' . $siswa->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $validated['lampiran_surat'] = $file->storeAs('lampiran_izin', $filename, 'public');
        }

        DB::beginTransaction();
        try {
            $izin = PengajuanIzin::create($validated + [
                'status_persetujuan' => 'disetujui',
                'diverifikasi_oleh' => auth()->id(),
            ]);

            $period = CarbonPeriod::create($izin->tanggal_mulai, $izin->tanggal_selesai);
            foreach ($period as $date) {
                Absensi::updateOrCreate(
                    ['siswa_id' => $siswa->id, 'tanggal' => $date->format('Y-m-d')],
                    ['status_id' => $izin->status_id, 'keterangan' => 'Input Wali Kelas: ' . $izin->alasan]
                );
            }

            DB::commit();
            return redirect()->route('wali.pengajuan-izin.index')->with('success', 'Data izin/sakit siswa berhasil disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan izin: ' . $e->getMessage())->withInput();
        }
    }
}
