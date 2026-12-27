<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Bulanan - {{ $namaBulan }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #222; }
        .header { text-align: center; margin-bottom: 14px; border-bottom: 2px solid #000; padding-bottom: 8px; }
        .header h2 { margin: 0 0 3px 0; font-size: 15px; }
        .header p { margin: 0; font-size: 10.5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 6px 8px; text-align: left; }
        th { background-color: #f0f0f0; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>SMK NEGERI 1 TRIMURJO</h2>
        <p>Leman Benawi, Kec. Trimurjo, Kab. Lampung Tengah, Lampung 34172</p>
        <p><strong>Laporan Rekapitulasi Absensi Siswa — {{ $namaBulan }}</strong></p>
    </div>
    <table>
        <thead>
            <tr><th width="5%">No</th><th>NISN</th><th>Nama Siswa</th><th>Kelas</th><th class="text-center">Hadir</th><th class="text-center">Dzuhur</th><th class="text-center">Izin</th><th class="text-center">Sakit</th><th class="text-center">Tidak Hadir</th></tr>
        </thead>
        <tbody>
            @forelse($rekapitulasi as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->nisn }}</td>
                    <td>{{ $row->nama_lengkap }}</td>
                    <td>{{ $row->kelas->nama_kelas }}</td>
                    <td class="text-center">{{ $row->total_hadir }}</td>
                    <td class="text-center">{{ $row->total_dzuhur }}</td>
                    <td class="text-center">{{ $row->total_izin }}</td>
                    <td class="text-center">{{ $row->total_sakit }}</td>
                    <td class="text-center">{{ $row->total_tidak_hadir }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
