<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    use HasFactory;

    // Nama tabel (Opsional jika sudah 'scores', tapi ditulis lebih aman)
    protected $table = 'scores';

    // Penting: Agar kita bisa simpan data langsung banyak (Mass Assignment)
    // Contoh: Score::create(['student_id' => 1, 'stars' => 3...]);
    protected $guarded = [];

    // Relasi: Setiap SKOR pasti milik SATU SISWA
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}