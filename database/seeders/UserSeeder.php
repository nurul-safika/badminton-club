<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@club.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Pelatih
        $pelatihs = [
            ['name' => 'Riko Pratama', 'email' => 'riko@club.com'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi@club.com'],
            ['name' => 'Budi Hartono', 'email' => 'budi@club.com'],
            ['name' => 'Rina Susanti', 'email' => 'rina@club.com'],
            ['name' => 'Hendra Wijaya', 'email' => 'hendra@club.com'],
        ];
        foreach ($pelatihs as $data) {
            User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'pelatih',
            ]);
        }

        $anggota = [
            ['name' => 'Andi Kurniawan', 'email' => 'andi@club.com'],
            ['name' => 'Budi Santoso', 'email' => 'budi@club.com'],
            ['name' => 'Citra Dewi', 'email' => 'citra@club.com'],
            ['name' => 'Dian Puspita', 'email' => 'dian@club.com'],
            ['name' => 'Eko Prasetyo', 'email' => 'eko@club.com'],
            ['name' => 'Tika', 'email' => 'tika@club.com'],
        ];
        foreach ($anggota as $data) {
            User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'anggota',
            ]);
        }
    }
}