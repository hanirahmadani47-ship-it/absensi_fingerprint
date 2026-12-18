<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'sesi_perkuliahan_id',
        'mahasiswa_id',
        'waktu_absensi',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'waktu_absensi' => 'datetime',
    ];

    public function sesiPerkuliahan(): BelongsTo
    {
        return $this->belongsTo(SesiPerkuliahan::class);
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}