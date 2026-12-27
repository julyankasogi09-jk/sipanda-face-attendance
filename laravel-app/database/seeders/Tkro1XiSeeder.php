<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class Tkro1XiSeeder extends Seeder
{
    public function run(): void
    {
        $kelas = Kelas::firstOrCreate(
            ['nama_kelas' => 'XI TKRO 1'],
            [
                'tingkat' => 'XI',
                'wali_kelas_id' => null,
                'keterangan' => 'Teknik Kendaraan Ringan Otomotif 1 (2026)',
            ]
        );

        $students = [
            ['nisn' => '0093539809', 'nama_lengkap' => 'ALDI FEBI SETIAWAN', 'no_hp_ortu' => '087824800252', 'alamat' => 'Simbarwaringin'],
            ['nisn' => '0104540927', 'nama_lengkap' => 'ALFIN FATHUL ANAM', 'no_hp_ortu' => '088286308498', 'alamat' => 'Trimurjo'],
            ['nisn' => 'TEMP-TKRO1-03', 'nama_lengkap' => 'ANANDA SAPUTRA', 'no_hp_ortu' => '083162680755', 'alamat' => 'Adipuro'],
            ['nisn' => '0098668737', 'nama_lengkap' => 'ANDRE ALVAHRI', 'no_hp_ortu' => '083171587742', 'alamat' => 'Trimurjo'],
            ['nisn' => '92561234', 'nama_lengkap' => 'ARIL PRIATNA', 'no_hp_ortu' => '087734956214', 'alamat' => 'Sidokerto'],
            ['nisn' => '0084245033', 'nama_lengkap' => 'BENI KURNIAWAN', 'no_hp_ortu' => null, 'alamat' => 'Simbarwaringin'],
            ['nisn' => '103459773', 'nama_lengkap' => 'BIMO WICAKSONO', 'no_hp_ortu' => '083800274135', 'alamat' => 'Sidokerto'],
            ['nisn' => '0091903303', 'nama_lengkap' => 'CECEP WANDA DINATA', 'no_hp_ortu' => '083190303506', 'alamat' => 'Rejo Agung'],
            ['nisn' => 'TEMP-TKRO1-09', 'nama_lengkap' => 'DANU AFRIZAL', 'no_hp_ortu' => '088274178132', 'alamat' => 'Trimurjo'],
            ['nisn' => '0095783023', 'nama_lengkap' => 'DAVIN FITRIAN', 'no_hp_ortu' => '083134194040', 'alamat' => 'Rejo Agung'],
            ['nisn' => '0097297301', 'nama_lengkap' => 'DEDEK MAULANA HIDAYATULLOH', 'no_hp_ortu' => null, 'alamat' => 'Adipuro'],
            ['nisn' => '0109718220', 'nama_lengkap' => 'DIRGA ZONATAN PRATAMA', 'no_hp_ortu' => '08812442496', 'alamat' => 'Liman Benawi'],
            ['nisn' => '0097458185', 'nama_lengkap' => 'DIRLY FADILLAH SAPUTRA', 'no_hp_ortu' => '089636460258', 'alamat' => 'Simbarwaringin'],
            ['nisn' => '0095975959', 'nama_lengkap' => 'FAHRI DESTA NUGRAHA', 'no_hp_ortu' => '08596266245', 'alamat' => 'Noto Harjo'],
            ['nisn' => '3104026094', 'nama_lengkap' => 'GALIH SAPUTRA', 'no_hp_ortu' => '089507991288', 'alamat' => 'Sidokerto'],
            ['nisn' => '0104863782', 'nama_lengkap' => 'ISMAIL ALSHOIBI', 'no_hp_ortu' => '083170106811', 'alamat' => 'Trimurjo'],
            ['nisn' => '3108455253', 'nama_lengkap' => 'M. AKHMADI RAMADHAN', 'no_hp_ortu' => '083813877919', 'alamat' => 'Rejo Agung'],
            ['nisn' => '3105961595', 'nama_lengkap' => 'MUHAMMAD NAZRIL ANAN', 'no_hp_ortu' => '083846160443', 'alamat' => 'Rejo Agung'],
            ['nisn' => '3106495267', 'nama_lengkap' => 'RADITYA AZRIL SAPUTRA', 'no_hp_ortu' => '083140044991', 'alamat' => 'Sukajawa'],
            ['nisn' => '0103879470', 'nama_lengkap' => 'REHAN', 'no_hp_ortu' => '085691253592', 'alamat' => 'Pedurungan'],
            ['nisn' => '0107128928', 'nama_lengkap' => 'RISQI FAJAR WAHYU PRATAMA', 'no_hp_ortu' => '083892216181', 'alamat' => 'Liman Benawi'],
            ['nisn' => '0096779878', 'nama_lengkap' => 'TEGAR DWI PRASETYA', 'no_hp_ortu' => '085742830844', 'alamat' => 'Liman Benawi'],
            ['nisn' => '0102394859', 'nama_lengkap' => 'VIKI FERDINAN', 'no_hp_ortu' => '0895413971444', 'alamat' => 'Liman Benawi'],
            ['nisn' => '0093118325', 'nama_lengkap' => 'WAHYU SAPUTRA', 'no_hp_ortu' => '083163415246', 'alamat' => 'Rejo Agung'],
            ['nisn' => '0104384064', 'nama_lengkap' => 'YUDA ANGGARA', 'no_hp_ortu' => '0895406145873', 'alamat' => 'Liman Benawi'],
            ['nisn' => '0103395004', 'nama_lengkap' => 'YUSUF AZRIL PRATAMA', 'no_hp_ortu' => '082179773145', 'alamat' => 'Liman Benawi'],
        ];

        foreach ($students as $s) {
            Siswa::updateOrCreate(
                ['nisn' => $s['nisn']],
                [
                    'kelas_id' => $kelas->id,
                    'nama_lengkap' => $s['nama_lengkap'],
                    'jenis_kelamin' => 'L',
                    'no_hp_ortu' => $s['no_hp_ortu'],
                    'alamat' => $s['alamat'],
                    'is_active' => true,
                ]
            );
        }
    }
}
