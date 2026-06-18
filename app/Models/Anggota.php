<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'telepon',
        'jenis_kelamin',
        'level',
        'status',
        'pelatih_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function prestasis()
    {
        return $this->hasMany(Prestasi::class);
    }

    public function pelatih()
    {
        return $this->belongsTo(Pelatih::class);
    }
    
}