<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Anggota;
use App\Models\JadwalLatihan;
use Illuminate\Database\Seeder;

class AbsensiSeeder extends Seeder
{
    public function run(): void
    {
        $anggotas = Anggota::all();
        $jadwal = JadwalLatihan::first();
        $status = ['Hadir', 'Hadir', 'Hadir', 'Izin', 'Sakit'];

        foreach ($anggotas as $index => $anggota) {
            Absensi::create([
                'anggota_id' => $anggota->id,
                'jadwal_latihan_id' => $jadwal->id,
                'tanggal' => now()->subDays(rand(1, 10)),
                'status_kehadiran' => $status[$index % count($status)],
                'keterangan' => $index % 2 == 0 ? null : 'Keterangan tambahan',
            ]);
        }
    }
}