<?php

namespace Database\Seeders;

use App\Models\Turnamen;
use Illuminate\Database\Seeder;

class TurnamenSeeder extends Seeder
{
    public function run(): void
    {
        Turnamen::create([
            'nama_turnamen' => 'Kejuaraan Bulutangkis Club 2026',
            'tanggal_mulai' => '2026-04-01',
            'tanggal_selesai' => '2026-04-05',
            'kategori' => 'Tunggal',
            'status' => 'Akan Datang',
        ]);
        Turnamen::create([
            'nama_turnamen' => 'Turnamen Ganda Campuran',
            'tanggal_mulai' => '2026-03-10',
            'tanggal_selesai' => '2026-03-12',
            'kategori' => 'Ganda',
            'status' => 'Berlangsung',
        ]);
    }
}