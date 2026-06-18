<?php

namespace Database\Seeders;

use App\Models\Pelatih;
use App\Models\User;
use Illuminate\Database\Seeder;

class PelatihSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', 'pelatih')->get();
        $data = [
            ['spesialisasi' => 'U-17 & Junior', 'telepon' => '081299887766'],
            ['spesialisasi' => 'Senior Putri', 'telepon' => '082188776655'],
            ['spesialisasi' => 'Junior', 'telepon' => '083177665544'],
            ['spesialisasi' => 'Senior', 'telepon' => '084166554433'],
            ['spesialisasi' => 'U-17 Putra', 'telepon' => '085155443322'],
        ];
        foreach ($users as $index => $user) {
            Pelatih::create([
                'user_id' => $user->id,
                'spesialisasi' => $data[$index]['spesialisasi'],
                'telepon' => $data[$index]['telepon'],
                'status' => 'Aktif',
            ]);
        }
    }
}