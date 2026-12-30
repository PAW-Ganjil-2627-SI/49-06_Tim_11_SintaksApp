<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Dosen;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Dr. Budi Santoso, S.Kom., M.T.',
                'nidn' => '0412058001',
                'jabatan' => 'Lektor Kepala',
                'kepakaran' => 'Sistem Informasi',
                'deskripsi' => 'Berfokus pada pengembangan sistem informasi dan transformasi digital.',
            ],
            [
                'nama' => 'Siti Rahmawati, S.Kom., M.Kom.',
                'nidn' => '0423088502',
                'jabatan' => 'Lektor',
                'kepakaran' => 'Rekayasa Perangkat Lunak',
                'deskripsi' => 'Memiliki keahlian dalam pengembangan aplikasi berbasis web dan mobile.',
            ],
            [
                'nama' => 'Andi Pratama, S.T., M.T.',
                'nidn' => '0407098203',
                'jabatan' => 'Asisten Ahli',
                'kepakaran' => 'Data Science',
                'deskripsi' => 'Berfokus pada pengolahan data, analisis data, dan machine learning.',
            ],
            [
                'nama' => 'Dewi Anggraini, S.Kom., M.Kom.',
                'nidn' => '0411128704',
                'jabatan' => 'Lektor',
                'kepakaran' => 'Keamanan Informasi',
                'deskripsi' => 'Memiliki keahlian dalam keamanan jaringan dan perlindungan data.',
            ],
            [
                'nama' => 'Rizky Firmansyah, S.Kom., M.T.',
                'nidn' => '0405068305',
                'jabatan' => 'Asisten Ahli',
                'kepakaran' => 'Artificial Intelligence',
                'deskripsi' => 'Berfokus pada penerapan kecerdasan buatan dalam sistem informasi.',
            ],
        ];

        foreach ($data as $dosen) {
            Dosen::create($dosen);
        }
    }
}
