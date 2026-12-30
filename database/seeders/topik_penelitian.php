<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TopikPenelitian;

class topik_penelitian extends Seeder
{
    public function run(): void
    {
        TopikPenelitian::create([
            'topik'       => 'Sistem Informasi Perpustakaan',
            'rumpun_ilmu' => 'Sistem Informasi',
            'kata_kunci'  => 'Web, Laravel',
            'deskripsi'   => 'Perpustakaan berbasis web.',
        ]);

        TopikPenelitian::create([
            'topik'       => 'Analisis Sentimen Ulasan',
            'rumpun_ilmu' => 'Data Mining',
            'kata_kunci'  => 'NLP',
            'deskripsi'   => 'Analisis ulasan pengguna.',
        ]);
    }
}