<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\ClassModel; // Pastikan sesuai nama Model Kelas kamu
use App\Models\Student;
use App\Models\Score;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Buat Akun Guru
        User::create([
            'name' => 'admin',
            'username' => 'admin', // Username untuk login
            'email' => 'admin@tulisasik.com',
            'password' => Hash::make('admin123'), // Password login
            'role' => 'admin'
        ]);

        // 2. Buat Kelas A & B
        $kelasA = ClassModel::create(['name' => 'Kelas A']);
        $kelasB = ClassModel::create(['name' => 'Kelas B']);

        // 3. Buat Siswa di Kelas A
        $siswa1 = Student::create([
            'class_id' => $kelasA->id,
            'name' => 'ANDI', // Huruf besar biar sesuai desain
            'gender' => 'L',
            'total_stars' => 5,
            'current_level' => 2
        ]);

        Student::create([
            'class_id' => $kelasA->id,
            'name' => 'SITI',
            'gender' => 'P',
            'total_stars' => 0,
            'current_level' => 0
        ]);

        // 4. Buat Contoh Riwayat Main (Skor) untuk Andi
        Score::create([
            'student_id' => $siswa1->id,
            'level_number' => 1,
            'stars' => 3,
            'created_at' => now()->subDays(2) // Main 2 hari lalu
        ]);
        
        Score::create([
            'student_id' => $siswa1->id,
            'level_number' => 2,
            'stars' => 2,
            'created_at' => now() // Baru main
        ]);
    }
}