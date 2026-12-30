<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswas')->insertOrIgnore([
            [
                'nama' => 'Nilna Mina Septiani',
                'nim' => '102022500190',
                'angkatan' => 2025,
                'sks' => 110,
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Budi Santoso',
                'nim' => '102022500191',
                'angkatan' => 2025,
                'sks' => 104,
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Siti Rahma',
                'nim' => '102022500192',
                'angkatan' => 2024,
                'sks' => 86,
                'status' => 'Tidak Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}