<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JamAbsensi extends Model
{
    protected $table = 'jam_absensi';

    protected $fillable = [
        'nama_pengaturan',
        'jam_masuk_mulai',
        'jam_masuk_selesai',
        'jam_dzuhur_mulai',
        'jam_dzuhur_selesai',
        'jam_pulang_mulai',
        'jam_pulang_selesai',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
