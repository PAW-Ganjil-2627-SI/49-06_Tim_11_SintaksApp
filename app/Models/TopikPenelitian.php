<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopikPenelitian extends Model
{
    
    protected $table = 'topik_penelitian_0292';
    
    
    public $timestamps = false; 

    
    protected $fillable = [
        'topik', 
        'rumpun_ilmu', 
        'kata_kunci', 
        'deskripsi',
        'dosen_id'
    ];
    public function dosen() {
        return $this->belongsTo(Dosen::class, 'dosen_id');;
    }
}