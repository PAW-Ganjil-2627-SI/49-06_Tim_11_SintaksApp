<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswas';

    protected $fillable = [
        'nama',
        'nim',
        'angkatan',
        'sks',
        'status',
        'dosen_id'
    ];

    public function edit() {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }
}