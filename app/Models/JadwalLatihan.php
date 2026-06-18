<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalLatihan extends Model
{
    use HasFactory;

    protected $fillable = [
        'hari',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'pelatih_id',
        'lokasi',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function pelatih()
    {
        return $this->belongsTo(Pelatih::class);
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }
}