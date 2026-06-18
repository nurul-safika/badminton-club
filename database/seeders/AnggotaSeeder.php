<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name' => 'Andi Kurniawan', 'email' => 'andi@club.com', 'level' => 'U-17', 'telepon' => '081234567890'],
            ['name' => 'Siti Rahayu', 'email' => 'siti@club.com', 'level' => 'Senior', 'telepon' => '082345678901'],
            ['name' => 'Farhan Maulana', 'email' => 'farhan@club.com', 'level' => 'Junior', 'telepon' => '083456789012'],
            ['name' => 'Linda Permata', 'email' => 'linda@club.com', 'level' => 'U-17', 'telepon' => '084567890123'],
            ['name' => 'Bambang Prayitno', 'email' => 'bambang@club.com', 'level' => 'U-17', 'telepon' => '085678901234'],
            ['name' => 'Dewi Anggraini', 'email' => 'dewianggraini@club.com', 'level' => 'Senior', 'telepon' => '086789012345'],
        ];

        foreach ($data as $item) {
            $user = User::create([
                'name' => $item['name'],
                'email' => $item['email'],
                'password' => Hash::make('password'),
                'role' => 'anggota',
            ]);
            Anggota::create([
                'user_id' => $user->id,
                'level' => $item['level'],
                'jenis_kelamin' => 'Putra', // sesuaikan
                'telepon' => $item['telepon'],
                'status' => 'Aktif',
                'pelatih_id' => null,
            ]);
        }
    }
}