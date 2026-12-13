<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\KategoriPrestasi;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['Admin GEMPI', 'admin@gempi.gpi',     'admin',     'AdminGempi#2026'],
            ['Pembina',     'pembina@gempi.gpi',   'pembina',   'PembinaGempi#2026'],
            ['Ketua Prodi', 'kaprodi@gempi.gpi',   'kaprodi',   'KaprodiGempi#2026'],
            ['Mahasiswa',   'mahasiswa@gempi.gpi', 'mahasiswa', 'MhsGempi#2026'],
        ];

        foreach ($akun as [$nama, $email, $role, $password]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $nama,
                    'password' => Hash::make($password),
                    'role' => $role,
                    'email_verified_at' => now(),
                ]
            );
        }
        foreach (['Akademik', 'Nonakademik', 'Pemrograman', 'Desain'] as $nama) {
            KategoriPrestasi::firstOrCreate(['nama' => $nama]);
        }
    }
}