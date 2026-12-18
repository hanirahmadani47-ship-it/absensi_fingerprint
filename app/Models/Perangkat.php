<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perangkat extends Model
{
    protected $table = 'perangkat';

    protected $fillable = [
        'kode_perangkat',
        'nama_perangkat',
        'lokasi',
        'ip_address',
        'status',
        'last_seen',
    ];

    protected function casts(): array
    {
        return [
            'last_seen' => 'datetime',
        ];
    }

    public function sesiPerkuliahan()
    {
        return $this->hasMany(SesiPerkuliahan::class);
    }
}
