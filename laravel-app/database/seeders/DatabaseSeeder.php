<?php

namespace Database\Seeders;

use App\Models\JamAbsensi;
use App\Models\Kelas;
use App\Models\Role;
use App\Models\Siswa;
use App\Models\StatusKehadiran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $adminRole = Role::create([
            'nama_role' => 'admin',
            'deskripsi' => 'Administrator / Tata Usaha Sekolah',
        ]);
        $waliRole = Role::create([
            'nama_role' => 'wali_kelas',
            'deskripsi' => 'Guru Wali Kelas',
        ]);

        // 2. Status Kehadiran
        StatusKehadiran::insert([
            ['kode_status' => 'H', 'nama_status' => 'Hadir'],
            ['kode_status' => 'I', 'nama_status' => 'Izin'],
            ['kode_status' => 'S', 'nama_status' => 'Sakit'],
            ['kode_status' => 'A', 'nama_status' => 'Tidak Hadir'],
        ]);

        // 3. Jam Absensi Default
        JamAbsensi::create([
            'nama_pengaturan' => 'Jadwal Reguler',
            'jam_masuk_mulai' => '06:00:00',
            'jam_masuk_selesai' => '08:30:00',
            'jam_pulang_mulai' => '13:00:00',
            'jam_pulang_selesai' => '17:00:00',
            'is_active' => true,
        ]);

        // 4. Users (Admin & Wali Kelas)
        User::create([
            'role_id' => $adminRole->id,
            'username' => 'admin',
            'email' => 'admin@smkn1trimurjo.sch.id',
            'password' => Hash::make('admin123'),
            'nama_lengkap' => 'Operator TU SMKN 1 Trimurjo',
            'is_active' => true,
        ]);

        $wali1 = User::create([
            'role_id' => $waliRole->id,
            'username' => 'wali.xtkj1',
            'email' => 'wali.xtkj1@smkn1trimurjo.sch.id',
            'password' => Hash::make('wali123'),
            'nama_lengkap' => 'Budi Santoso, S.Kom.',
            'is_active' => true,
        ]);

        $wali2 = User::create([
            'role_id' => $waliRole->id,
            'username' => 'wali.xiakl1',
            'email' => 'wali.xiakl1@smkn1trimurjo.sch.id',
            'password' => Hash::make('wali123'),
            'nama_lengkap' => 'Siti Rahayu, S.Pd.',
            'is_active' => true,
        ]);

        // 5. Kelas (tanpa tabel jurusan terpisah)
        $kelas1 = Kelas::create([
            'nama_kelas' => 'X TKJ 1',
            'tingkat' => 'X',
            'wali_kelas_id' => $wali1->id,
            'keterangan' => 'Teknik Komputer dan Jaringan 1',
        ]);

        $kelas2 = Kelas::create([
            'nama_kelas' => 'XI AKL 1',
            'tingkat' => 'XI',
            'wali_kelas_id' => $wali2->id,
            'keterangan' => 'Akuntansi dan Keuangan Lembaga 1',
        ]);

        Kelas::create([
            'nama_kelas' => 'XII TKR 1',
            'tingkat' => 'XII',
            'wali_kelas_id' => null,
            'keterangan' => 'Teknik Kendaraan Ringan 1',
        ]);

        // 6. Contoh Siswa
        $siswaList = [
            ['kelas_id' => $kelas1->id, 'nisn' => '0081234501', 'nama_lengkap' => 'Ahmad Fauzi', 'jenis_kelamin' => 'L', 'no_hp_ortu' => '081234560001'],
            ['kelas_id' => $kelas1->id, 'nisn' => '0081234502', 'nama_lengkap' => 'Dewi Lestari', 'jenis_kelamin' => 'P', 'no_hp_ortu' => '081234560002'],
            ['kelas_id' => $kelas1->id, 'nisn' => '0081234503', 'nama_lengkap' => 'Rizky Pratama', 'jenis_kelamin' => 'L', 'no_hp_ortu' => '081234560003'],
            ['kelas_id' => $kelas2->id, 'nisn' => '0071234504', 'nama_lengkap' => 'Putri Amelia', 'jenis_kelamin' => 'P', 'no_hp_ortu' => '081234560004'],
            ['kelas_id' => $kelas2->id, 'nisn' => '0071234505', 'nama_lengkap' => 'Bagas Saputra', 'jenis_kelamin' => 'L', 'no_hp_ortu' => '081234560005'],
        ];

        foreach ($siswaList as $s) {
            Siswa::create($s + ['alamat' => 'Trimurjo, Lampung Tengah', 'is_active' => true]);
        }
    }
}
