<?php

namespace Database\Seeders;

use App\Models\JadwalLatihan;
use App\Models\Pelatih;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $pelatihs = Pelatih::all();
        $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $jamMulai = ['08:00', '10:00', '14:00', '16:00'];
        foreach ($pelatihs as $index => $pelatih) {
            JadwalLatihan::create([
                'hari' => $hari[$index % count($hari)],
                'jam_mulai' => $jamMulai[$index % count($jamMulai)],
                'jam_selesai' => date('H:i', strtotime($jamMulai[$index % count($jamMulai)]) + 7200),
                'pelatih_id' => $pelatih->id,
                'lokasi' => 'Lapangan ' . chr(65 + $index),
                'status' => 'Aktif',
            ]);
        }
    }
}