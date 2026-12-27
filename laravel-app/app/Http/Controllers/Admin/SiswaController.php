<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FaceProfile;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::with('kelas')->withCount(['faceProfiles' => fn ($q) => $q->where('is_active', true)]);

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn ($q) => $q->where('nama_lengkap', 'like', "%{$search}%")->orWhere('nisn', 'like', "%{$search}%"));
        }

        $siswa = $query->orderBy('nama_lengkap')->paginate(20);
        $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();

        return view('admin.siswa.index', compact('siswa', 'kelasList'));
    }

    public function create()
    {
        $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        return view('admin.siswa.create', compact('kelasList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'nisn' => 'required|string|max:20|unique:siswa,nisn',
            'nama_lengkap' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp_ortu' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        Siswa::create($validated + ['is_active' => true]);

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        return view('admin.siswa.edit', compact('siswa', 'kelasList'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'nisn' => 'required|string|max:20|unique:siswa,nisn,' . $siswa->id,
            'nama_lengkap' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp_ortu' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $siswa->update($validated);
        $this->reloadFaceService();

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        foreach ($siswa->faceProfiles as $fp) {
            if ($fp->foto_referensi) {
                Storage::disk('public')->delete($fp->foto_referensi);
            }
        }
        $siswa->delete();
        $this->reloadFaceService();

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    public function enrollFace(Siswa $siswa)
    {
        $siswa->load(['kelas', 'faceProfiles' => fn ($q) => $q->orderByDesc('created_at')]);
        return view('admin.siswa.face', compact('siswa'));
    }

    public function storeFace(Request $request, Siswa $siswa)
    {
        $request->validate([
            'image_base64' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        if (!$request->filled('image_base64') && !$request->hasFile('foto')) {
            return response()->json(['success' => false, 'message' => 'Kirim foto atau capture webcam terlebih dahulu.'], 422);
        }

        $faceServiceUrl = rtrim(env('FACE_SERVICE_URL', 'http://127.0.0.1:8001'), '/');

        try {
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $rawBytes = file_get_contents($file->getRealPath());
                $ext = $file->getClientOriginalExtension() ?: 'jpg';
                $response = Http::timeout(20)
                    ->attach('file', $rawBytes, 'face.' . $ext)
                    ->post($faceServiceUrl . '/api/face/extract');
            } else {
                $b64 = $request->input('image_base64');
                $response = Http::timeout(20)
                    ->post($faceServiceUrl . '/api/face/extract', [
                        'image_base64' => $b64,
                    ]);
                $cleanB64 = str_contains($b64, ',') ? explode(',', $b64, 2)[1] : $b64;
                $rawBytes = base64_decode($cleanB64);
                $ext = 'jpg';
            }

            if (!$response->successful()) {
                $detail = $response->json('detail') ?? 'Gagal mengekstrak wajah dari gambar.';
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $detail], 422);
                }
                return back()->with('error', $detail);
            }

            $embedding = $response->json('embedding');
            $filename = 'faces/siswa_' . $siswa->id . '_' . time() . '_' . uniqid() . '.' . $ext;
            Storage::disk('public')->put($filename, $rawBytes);

            FaceProfile::create([
                'siswa_id' => $siswa->id,
                'embedding' => json_encode($embedding),
                'foto_referensi' => $filename,
                'is_active' => true,
            ]);

            $this->reloadFaceService();

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Sampel wajah berhasil didaftarkan!']);
            }
            return back()->with('success', 'Sampel wajah berhasil didaftarkan!');
        } catch (\Throwable $e) {
            $msg = 'Layanan Face Recognition Python tidak merespons (' . $e->getMessage() . '). Pastikan face-service berjalan di port 8001.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 500);
            }
            return back()->with('error', $msg);
        }
    }

    public function deleteFace(Siswa $siswa, FaceProfile $faceProfile)
    {
        if ($faceProfile->siswa_id !== $siswa->id) {
            abort(403);
        }

        if ($faceProfile->foto_referensi) {
            Storage::disk('public')->delete($faceProfile->foto_referensi);
        }
        $faceProfile->delete();
        $this->reloadFaceService();

        return back()->with('success', 'Sampel wajah berhasil dihapus.');
    }

    private function reloadFaceService(): void
    {
        try {
            $faceServiceUrl = rtrim(env('FACE_SERVICE_URL', 'http://127.0.0.1:8001'), '/');
            Http::timeout(5)->post($faceServiceUrl . '/api/face/reload');
        } catch (\Throwable) {
            // Abaikan jika service sedang offline
        }
    }
}
