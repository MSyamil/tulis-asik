<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Tabel Kelas (Untuk Dashboard Guru)
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: "Kelas A", "Kelas B"
            $table->timestamps();
        });

        // 2. Tabel Siswa (Login Ortu & Profil)
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->string('name');     // Nama Anak
            $table->enum('gender', ['L', 'P']); 
            $table->integer('total_stars')->default(0); 
            $table->integer('current_level')->default(0); 
            $table->timestamps();
        });

        // 3. Tabel Skor/Riwayat (Untuk Grafik Laporan)
        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->string('level_number'); // Angka berapa (0-9)
            $table->integer('stars');        // Dapat bintang berapa
            $table->timestamps();
        });
        
        // 4. Modifikasi Tabel Users (Agar Guru bisa login pakai Username)
        Schema::table('users', function (Blueprint $table) {
            // Kita tambah kolom username setelah kolom name
            $table->string('username')->unique()->after('name');
            $table->string('role')->default('guru')->after('password');
        });
    }

    public function down()
    {
        Schema::dropIfExists('scores');
        Schema::dropIfExists('students');
        Schema::dropIfExists('classes');
        
        // Hapus kolom tambahan di users jika di-rollback
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'role']);
        });
    }
};