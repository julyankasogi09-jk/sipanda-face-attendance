<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\StatusKehadiran;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $query = Absensi::with(['siswa.kelas', 'status']);

        $tanggal = $request->input('tanggal', Carbon::today()->format('Y-m-d'));
        $query->whereDate('tanggal', $tanggal);

        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', fn ($q) => $q->where('kelas_id', $request->kelas_id));
        }

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        $absensi = $query->orderByDesc('jam_masuk')->paginate(25);
        $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $statusList = StatusKehadiran::all();

        return view('admin.absensi.index', compact('absensi', 'kelasList', 'statusList', 'tanggal'));
    }

    public function create()
    {
        $siswaList = Siswa::with('kelas')->where('is_active', true)->orderBy('nama_lengkap')->get();
        $statusList = StatusKehadiran::all();
        return view('admin.absensi.create', compact('siswaList', 'statusList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'tanggal' => 'required|date',
            'status_id' => 'required|exists:status_kehadiran,id',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_dzuhur' => 'nullable|date_format:H:i',
            'jam_pulang' => 'nullable|date_format:H:i|after:jam_masuk',
            'keterangan' => 'nullable|string|max:255',
        ]);

        if (Absensi::where('siswa_id', $validated['siswa_id'])->whereDate('tanggal', $validated['tanggal'])->exists()) {
            return back()->with('error', 'Absensi siswa pada tanggal tersebut sudah ada.')->withInput();
        }

        Absensi::create($validated);

        return redirect()->route('admin.absensi.index', ['tanggal' => $validated['tanggal']])
            ->with('success', 'Data absensi berhasil ditambahkan.');
    }

    public function edit(Absensi $absensi)
    {
        $absensi->load('siswa.kelas');
        $statusList = StatusKehadiran::all();
        return view('admin.absensi.edit', compact('absensi', 'statusList'));
    }

    public function update(Request $request, Absensi $absensi)
    {
        $validated = $request->validate([
            'status_id' => 'required|exists:status_kehadiran,id',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_dzuhur' => 'nullable|date_format:H:i',
            'jam_pulang' => 'nullable|date_format:H:i',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $absensi->update($validated);

        return redirect()->route('admin.absensi.index', ['tanggal' => $absensi->tanggal->format('Y-m-d')])
            ->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();
        return back()->with('success', 'Data absensi berhasil dihapus.');
    }
}
