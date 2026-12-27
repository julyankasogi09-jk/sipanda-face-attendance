<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusKehadiran extends Model
{
    public $timestamps = false;

    protected $table = 'status_kehadiran';

    protected $fillable = ['kode_status', 'nama_status'];

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'status_id');
    }

    public function pengajuanIzin(): HasMany
    {
        return $this->hasMany(PengajuanIzin::class, 'status_id');
    }
}
