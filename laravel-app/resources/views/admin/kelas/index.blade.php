@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-building"></i> Data Kelas</h2>
        <p class="text-muted mb-0">Kelola daftar kelas SMK Negeri 1 Trimurjo</p>
    </div>
    <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Kelas
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="6%">No</th>
                        <th>Nama Kelas</th>
                        <th>Tingkat</th>
                        <th>Wali Kelas</th>
                        <th>Jumlah Siswa</th>
                        <th width="16%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelas as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-semibold">
                                <a href="{{ route('admin.siswa.index', ['kelas_id' => $item->id]) }}" class="text-decoration-none">
                                    {{ $item->nama_kelas }}
                                </a>
                            </td>
                            <td><span class="badge bg-dark">{{ $item->tingkat }}</span></td>
                            <td>{{ $item->waliKelas?->nama_lengkap ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.siswa.index', ['kelas_id' => $item->id]) }}" class="badge bg-info text-decoration-none">
                                    {{ $item->siswa_count }} Siswa
                                </a>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.kelas.edit', $item) }}" class="btn btn-sm btn-warning" title="Edit Kelas"><i class="bi bi-pencil"></i></a>
                                    @if($item->siswa_count > 0)
                                        <form action="{{ route('admin.kelas.clear-students', $item) }}" method="POST" onsubmit="return confirm('Kosongkan seluruh {{ $item->siswa_count }} siswa di kelas {{ $item->nama_kelas }}? Data absensi dan wajah siswa di kelas ini juga akan terhapus.')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Kosongkan Siswa di Kelas Ini">
                                                <i class="bi bi-person-x"></i> Kosongkan Siswa
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.kelas.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus kelas {{ $item->nama_kelas }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus Kelas"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data kelas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
