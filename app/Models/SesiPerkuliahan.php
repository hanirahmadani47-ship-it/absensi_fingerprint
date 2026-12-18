<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiPerkuliahan extends Model
{
    protected $table = 'sesi_perkuliahan';

    protected $fillable = [
        'jadwal_kuliah_id',
        'perangkat_id',
        'pertemuan_ke',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function jadwalKuliah()
    {
        return $this->belongsTo(JadwalKuliah::class);
    }

    public function perangkat()
    {
        return $this->belongsTo(Perangkat::class);
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }
}
