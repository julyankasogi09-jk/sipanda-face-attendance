<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'siswa_id',
        'status_id',
        'tanggal',
        'jam_masuk',
        'jam_dzuhur',
        'jam_pulang',
        'confidence_score',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'confidence_score' => 'decimal:4',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(StatusKehadiran::class, 'status_id');
    }
}
