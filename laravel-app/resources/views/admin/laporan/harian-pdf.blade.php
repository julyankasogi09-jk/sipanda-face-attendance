<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Harian - {{ $tanggal }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #222; }
        .header { text-align: center; margin-bottom: 14px; border-bottom: 2px solid #000; padding-bottom: 8px; }
        .header h2 { margin: 0 0 3px 0; font-size: 15px; }
        .header p { margin: 0; font-size: 10.5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 6px 8px; text-align: left; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <div class="header">
        <h2>SMK NEGERI 1 TRIMURJO</h2>
        <p>Leman Benawi, Kec. Trimurjo, Kab. Lampung Tengah, Lampung 34172</p>
        <p><strong>Laporan Absensi Siswa Harian — {{ \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F Y') }}</strong></p>
    </div>
    <table>
        <thead>
            <tr><th width="5%">No</th><th>NISN</th><th>Nama Siswa</th><th>Kelas</th><th>Masuk</th><th>Dzuhur</th><th>Pulang</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse($absensi as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->siswa->nisn }}</td>
                    <td>{{ $item->siswa->nama_lengkap }}</td>
                    <td>{{ $item->siswa->kelas->nama_kelas }}</td>
                    <td>{{ $item->jam_masuk ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') : '-' }}</td>
                    <td>{{ $item->jam_dzuhur ? \Carbon\Carbon::parse($item->jam_dzuhur)->format('H:i') : '-' }}</td>
                    <td>{{ $item->jam_pulang ? \Carbon\Carbon::parse($item->jam_pulang)->format('H:i') : '-' }}</td>
                    <td>{{ $item->status->nama_status }}</td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center;">Tidak ada data absensi.</td></tr>
            @endforelse
        </tbody>
    </table>
    <p style="margin-top: 10px;"><strong>Ringkasan:</strong> Hadir: {{ $stats['hadir'] }} | Izin: {{ $stats['izin'] }} | Sakit: {{ $stats['sakit'] }} | Tidak Hadir: {{ $stats['tidak_hadir'] }}</p>
</body>
</html>
