@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-people"></i> Data Siswa</h2>
        <p class="text-muted mb-0">Kelola biodata siswa dan registrasi wajah untuk absensi</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" id="btn-open-import-siswa" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importSiswaModal">
            <i class="bi bi-file-earmark-excel"></i> Import Siswa
        </button>
        <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus"></i> Tambah Siswa
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.siswa.index') }}" method="GET" data-ajax-filter="siswa-results" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-semibold">Filter Kelas</label>
                <select name="kelas_id" id="filter-kelas-id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-semibold">Cari Nama / NISN</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Ketik nama atau NISN...">
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.siswa.index') }}" data-ajax-reset class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div id="siswa-results" class="card">
    <div class="card-body">
        @if($siswa->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>NISN</th>
                            <th>Nama Lengkap</th>
                            <th>Kelas</th>
                            <th>Wajah Terdaftar</th>
                            <th>Status</th>
                            <th width="22%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($siswa as $i => $item)
                            <tr>
                                <td>{{ $siswa->firstItem() + $i }}</td>
                                <td><code>{{ $item->nisn }}</code></td>
                                <td class="fw-semibold">{{ $item->nama_lengkap }}</td>
                                <td>{{ $item->kelas->nama_kelas }}</td>
                                <td>
                                    @if($item->face_profiles_count > 0)
                                        <span class="badge bg-success">{{ $item->face_profiles_count }} Sampel</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Daftar</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.siswa.face', $item) }}" class="btn btn-sm btn-info text-white" title="Registrasi Wajah">
                                            <i class="bi bi-person-bounding-box"></i> Wajah
                                        </a>
                                        <a href="{{ route('admin.siswa.edit', $item) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.siswa.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus siswa ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $siswa->withQueryString()->links() }}</div>
        @else
            <p class="text-center text-muted py-4 mb-0">Belum ada data siswa.</p>
        @endif
    </div>
</div>

<!-- Modal Import Siswa -->
<div class="modal fade" id="importSiswaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="import-siswa-form" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-file-earmark-excel text-success"></i> Import Data Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kelas Tujuan <span class="text-danger">*</span></label>
                        <select id="import-kelas-select" class="form-select" required>
                            @foreach($kelasList as $k)
                                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih File Excel (.xlsx) atau CSV <span class="text-danger">*</span></label>
                        <input type="file" name="file_siswa" class="form-control" accept=".xlsx,.csv,.txt" required>
                        <div class="form-text">Pastikan terdapat kolom <code>NAMA</code> (opsional: <code>NISN</code>, <code>NO WA</code>/<code>NO HP</code>, <code>ALAMAT</code>, <code>JK</code>).</div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Nama Sheet (Opsional, khusus .xlsx)</label>
                        <input type="text" name="sheet_name" class="form-control" placeholder="Contoh: TKR1, TKJ, RPL (kosongkan untuk otomatis)">
                        <div class="form-text">Jika dikosongkan, sistem otomatis mencari sheet yang mirip dengan nama kelas atau memakai Sheet 1.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-upload"></i> Import Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const importForm = document.getElementById('import-siswa-form');
    const kelasSelect = document.getElementById('import-kelas-select');
    const filterKelas = document.getElementById('filter-kelas-id');
    const btnOpen = document.getElementById('btn-open-import-siswa');
    const actionTemplate = @json(route('admin.kelas.import-students', ['kela' => '__KELAS_ID__']));

    function syncAction() {
        if (kelasSelect && kelasSelect.value) {
            importForm.action = actionTemplate.replace('__KELAS_ID__', kelasSelect.value);
        }
    }

    if (btnOpen) {
        btnOpen.addEventListener('click', function () {
            if (filterKelas && filterKelas.value) {
                kelasSelect.value = filterKelas.value;
            }
            syncAction();
        });
    }

    if (kelasSelect) {
        kelasSelect.addEventListener('change', syncAction);
        syncAction();
    }
});
</script>
@endpush
