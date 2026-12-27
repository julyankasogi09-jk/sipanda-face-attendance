<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JamAbsensi;
use Illuminate\Http\Request;

class JamAbsensiController extends Controller
{
    public function index()
    {
        $jadwal = JamAbsensi::orderByDesc('is_active')->orderBy('nama_pengaturan')->get();
        return view('admin.jam-absensi.index', compact('jadwal'));
    }

    public function update(Request $request, JamAbsensi $jamAbsensi)
    {
        $validated = $request->validate([
            'jam_masuk_mulai' => 'required|date_format:H:i',
            'jam_masuk_selesai' => 'required|date_format:H:i|after:jam_masuk_mulai',
            'jam_dzuhur_mulai' => 'required|date_format:H:i',
            'jam_dzuhur_selesai' => 'required|date_format:H:i|after:jam_dzuhur_mulai',
            'jam_pulang_mulai' => 'required|date_format:H:i|after:jam_masuk_selesai',
            'jam_pulang_selesai' => 'required|date_format:H:i|after:jam_pulang_mulai',
        ]);

        $jamAbsensi->update([
            'jam_masuk_mulai' => $validated['jam_masuk_mulai'] . ':00',
            'jam_masuk_selesai' => $validated['jam_masuk_selesai'] . ':00',
            'jam_dzuhur_mulai' => $validated['jam_dzuhur_mulai'] . ':00',
            'jam_dzuhur_selesai' => $validated['jam_dzuhur_selesai'] . ':00',
            'jam_pulang_mulai' => $validated['jam_pulang_mulai'] . ':00',
            'jam_pulang_selesai' => $validated['jam_pulang_selesai'] . ':00',
        ]);

        return back()->with('success', 'Jadwal jam absensi berhasil diperbarui.');
    }
}
