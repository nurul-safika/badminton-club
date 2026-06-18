<?php

namespace Database\Seeders;

use App\Models\Prestasi;
use App\Models\Anggota;
use Illuminate\Database\Seeder;

class PrestasiSeeder extends Seeder
{
    public function run(): void
    {
        $anggotas = Anggota::all();
        $prestasiData = [
            ['nama_prestasi' => 'Juara 1 Tunggal Putra', 'tingkat' => 'Nasional', 'deskripsi' => 'Kejuaraan Nasional'],
            ['nama_prestasi' => 'Juara 2 Ganda Campuran', 'tingkat' => 'Lokal', 'deskripsi' => 'Turnamen Kota'],
            ['nama_prestasi' => 'Juara 3 Beregu', 'tingkat' => 'Provinsi', 'deskripsi' => 'Piala Gubernur'],
        ];
        foreach ($anggotas as $anggota) {
            foreach ($prestasiData as $p) {
                Prestasi::create([
                    'anggota_id' => $anggota->id,
                    'nama_prestasi' => $p['nama_prestasi'],
                    'tingkat' => $p['tingkat'],
                    'tanggal' => now()->subDays(rand(1, 60)),
                    'deskripsi' => $p['deskripsi'],
                ]);
            }
        }
    }
}