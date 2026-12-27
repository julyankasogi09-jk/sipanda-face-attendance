<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with('waliKelas')->withCount('siswa')->orderBy('tingkat')->orderBy('nama_kelas')->get();
        return view('admin.kelas.index', compact('kelas'));
    }

    public function create()
    {
        $waliList = User::whereHas('role', fn ($q) => $q->where('nama_role', 'wali_kelas'))
            ->where('is_active', true)
            ->orderBy('nama_lengkap')
            ->get();

        return view('admin.kelas.create', compact('waliList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas',
            'tingkat' => 'required|in:X,XI,XII',
            'wali_kelas_id' => 'nullable|exists:users,id',
            'keterangan' => 'nullable|string|max:150',
        ]);

        Kelas::create($validated);

        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kela)
    {
        $waliList = User::whereHas('role', fn ($q) => $q->where('nama_role', 'wali_kelas'))
            ->where('is_active', true)
            ->orderBy('nama_lengkap')
            ->get();

        return view('admin.kelas.edit', ['kelas' => $kela, 'waliList' => $waliList]);
    }

    public function update(Request $request, Kelas $kela)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas,' . $kela->id,
            'tingkat' => 'required|in:X,XI,XII',
            'wali_kelas_id' => 'nullable|exists:users,id',
            'keterangan' => 'nullable|string|max:150',
        ]);

        $kela->update($validated);

        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela)
    {
        if ($kela->siswa()->count() > 0) {
            return back()->with('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa.');
        }

        $kela->delete();
        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil dihapus.');
    }

    public function clearStudents(Kelas $kela)
    {
        $kela->load('siswa.faceProfiles');
        $count = $kela->siswa->count();

        foreach ($kela->siswa as $siswa) {
            foreach ($siswa->faceProfiles as $fp) {
                if ($fp->foto_referensi) {
                    Storage::disk('public')->delete($fp->foto_referensi);
                }
            }
            $siswa->delete();
        }

        try {
            $faceServiceUrl = rtrim(env('FACE_SERVICE_URL', 'http://127.0.0.1:8001'), '/');
            Http::timeout(5)->post($faceServiceUrl . '/api/face/reload');
        } catch (\Throwable) {
        }

        return redirect()->route('admin.kelas.index')
            ->with('success', "Berhasil mengosongkan {$count} siswa dari kelas {$kela->nama_kelas}.");
    }

    public function importStudents(Request $request, Kelas $kela)
    {
        $request->validate([
            'file_siswa' => 'required|file|mimes:xlsx,csv,txt|max:10240',
            'sheet_name' => 'nullable|string|max:50',
        ]);

        $file = $request->file('file_siswa');
        $ext = strtolower($file->getClientOriginalExtension());
        $sheetName = trim((string) $request->input('sheet_name', ''));

        $rows = $ext === 'xlsx'
            ? $this->parseXlsxRows($file->getRealPath(), $sheetName ?: $kela->nama_kelas)
            : $this->parseCsvRows($file->getRealPath());

        if (empty($rows)) {
            return back()->with('error', 'File kosong atau format tidak dapat dibaca.');
        }

        // Cari baris header (mengandung kolom NAMA)
        $headerIdx = null;
        $colMap = ['nama' => null, 'nisn' => null, 'hp' => null, 'alamat' => null, 'jk' => null];

        foreach ($rows as $idx => $row) {
            foreach ($row as $colKey => $val) {
                $upper = strtoupper(trim((string) $val));
                if (in_array($upper, ['NAMA', 'NAMA LENGKAP', 'NAMA SISWA'], true)) {
                    $headerIdx = $idx;
                    $colMap['nama'] = $colKey;
                } elseif (in_array($upper, ['NISN', 'NIS'], true)) {
                    $colMap['nisn'] = $colKey;
                } elseif (in_array($upper, ['NO WA', 'NO. WA', 'NO HP', 'NO. HP', 'HP', 'WA', 'NO HP ORTU'], true)) {
                    $colMap['hp'] = $colKey;
                } elseif ($upper === 'ALAMAT') {
                    $colMap['alamat'] = $colKey;
                } elseif (in_array($upper, ['JK', 'L/P', 'JENIS KELAMIN'], true)) {
                    $colMap['jk'] = $colKey;
                }
            }
            if ($headerIdx !== null) {
                break;
            }
        }

        if ($headerIdx === null || $colMap['nama'] === null) {
            return back()->with('error', 'Kolom header "NAMA" tidak ditemukan pada file. Pastikan ada kolom NAMA.');
        }

        $imported = 0;
        DB::beginTransaction();
        try {
            foreach (array_slice($rows, $headerIdx + 1, null, true) as $rowNum => $row) {
                $nama = trim((string) ($row[$colMap['nama']] ?? ''));
                if ($nama === '' || strtoupper($nama) === 'NAMA') {
                    continue;
                }

                $nisn = $colMap['nisn'] !== null ? trim((string) ($row[$colMap['nisn']] ?? '')) : '';
                if ($nisn === '') {
                    $nisn = 'IMP-' . $kela->id . '-' . ($rowNum + 1);
                }

                $hp = $colMap['hp'] !== null ? trim((string) ($row[$colMap['hp']] ?? '')) : null;
                $alamat = $colMap['alamat'] !== null ? trim((string) ($row[$colMap['alamat']] ?? '')) : null;
                $jkRaw = $colMap['jk'] !== null ? strtoupper(trim((string) ($row[$colMap['jk']] ?? ''))) : '';
                $jk = in_array($jkRaw, ['P', 'PEREMPUAN'], true) ? 'P' : 'L';

                Siswa::updateOrCreate(
                    ['nisn' => $nisn],
                    [
                        'kelas_id' => $kela->id,
                        'nama_lengkap' => $nama,
                        'jenis_kelamin' => $jk,
                        'no_hp_ortu' => $hp !== '' ? $hp : null,
                        'alamat' => $alamat !== '' ? $alamat : null,
                        'is_active' => true,
                    ]
                );
                $imported++;
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengimpor data siswa: ' . $e->getMessage());
        }

        return redirect()->route('admin.siswa.index', ['kelas_id' => $kela->id])
            ->with('success', "Berhasil mengimpor {$imported} siswa ke kelas {$kela->nama_kelas}.");
    }

    private function parseCsvRows(string $path): array
    {
        $rows = [];
        if (($handle = fopen($path, 'r')) !== false) {
            $firstLine = fgets($handle);
            rewind($handle);
            $delimiter = (substr_count((string) $firstLine, ';') > substr_count((string) $firstLine, ',')) ? ';' : ',';
            while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
                $rows[] = $data;
            }
            fclose($handle);
        }
        return $rows;
    }

    private function parseXlsxRows(string $path, string $preferredSheet = ''): array
    {
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            return [];
        }

        $sharedStrings = [];
        if (($ssXml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            $xml = @simplexml_load_string($ssXml);
            if ($xml) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } else {
                        $text = '';
                        foreach ($si->r as $r) {
                            $text .= (string) $r->t;
                        }
                        $sharedStrings[] = $text;
                    }
                }
            }
        }

        // Cari sheet yang cocok dengan nama sheet/kelas, jika tidak ada pakai sheet1
        $targetSheetIdx = 1;
        if (($wbXml = $zip->getFromName('xl/workbook.xml')) !== false && $preferredSheet !== '') {
            $wb = @simplexml_load_string($wbXml);
            $normPref = strtolower(preg_replace('/[^a-z0-9]/i', '', $preferredSheet));
            if ($wb && isset($wb->sheets->sheet)) {
                $i = 1;
                foreach ($wb->sheets->sheet as $sheet) {
                    $sName = strtolower(preg_replace('/[^a-z0-9]/i', '', (string) $sheet['name']));
                    if ($sName !== '' && ($sName === $normPref || str_contains($normPref, $sName) || str_contains($sName, $normPref))) {
                        $targetSheetIdx = $i;
                        break;
                    }
                    $i++;
                }
            }
        }

        $rows = [];
        $sheetXml = $zip->getFromName("xl/worksheets/sheet{$targetSheetIdx}.xml");
        if ($sheetXml !== false) {
            $sXml = @simplexml_load_string($sheetXml);
            if ($sXml && isset($sXml->sheetData->row)) {
                foreach ($sXml->sheetData->row as $row) {
                    $rowData = [];
                    foreach ($row->c as $c) {
                        $ref = (string) $c['r'];
                        $colLetters = preg_replace('/[0-9]/', '', $ref);
                        $type = (string) $c['t'];
                        $val = (string) $c->v;
                        if ($type === 's' && isset($sharedStrings[(int) $val])) {
                            $val = $sharedStrings[(int) $val];
                        } elseif ($type === 'inlineStr' && isset($c->is->t)) {
                            $val = (string) $c->is->t;
                        }
                        $rowData[$colLetters] = trim($val);
                    }
                    if (!empty($rowData)) {
                        $rows[] = $rowData;
                    }
                }
            }
        }

        $zip->close();
        return $rows;
    }
}
