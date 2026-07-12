<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    use HasFactory;

    // --- TAMBAHKAN BARIS INI ---
    // Memberitahu Laravel bahwa tabel yang dipakai adalah 'classes', bukan 'class_models'
    protected $table = 'classes'; 
    // ---------------------------

    protected $guarded = [];

    // Relasi ke Siswa
    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }
}