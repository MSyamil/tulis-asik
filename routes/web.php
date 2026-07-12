<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; 
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\GameController;

/*
|--------------------------------------------------------------------------
| Web Routes (Jalur Utama)
|--------------------------------------------------------------------------
*/

// --- 1. HALAMAN UTAMA & LOGIN ---
// Halaman login
Route::get('/', function () {
    // Redirect otomatis jika sudah login
    if (Auth::check()) return redirect()->route('guru.dashboard');
    if (session()->has('student_id')) return redirect()->route('ortu.dashboard');
    return view('login'); 
})->name('login');


// --- 2. PROSES AUTHENTICATION ---
// proses login siswa (orang tua)
Route::post('/login-siswa', [AuthController::class, 'loginSiswa'])->name('ortu.login');
// proses login guru(admin)
Route::post('/login-guru', [AuthController::class, 'loginGuru'])->name('guru.login');
// Route ini ditaruh di luar middleware group agar bisa diakses oleh siapa saja yang login
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// --- 3. AREA ORANG TUA / SISWA ---

// Middleware 'check.siswa' yang tadi kita buat
Route::middleware(['web', 'check.siswa'])->group(function () {
    // Menggunakan Controller untuk dashboard
    Route::get('/laporan-anak', [AuthController::class, 'dashboardOrtu'])->name('ortu.dashboard');
});


// --- 4. AREA GURU ---

Route::middleware(['auth'])->group(function () {
    // tampilan dashboard guru
    // CRUD kelas
    Route::get('/dashboard-guru', [GuruController::class, 'index'])->name('guru.dashboard');
    Route::post('/tambah-kelas', [GuruController::class, 'storeClass'])->name('guru.kelas.store');
    Route::put('/kelas/{id}', [GuruController::class, 'updateClass'])->name('guru.kelas.update');
    Route::delete('/kelas/{id}', [GuruController::class, 'deleteClass'])->name('guru.kelas.delete');

    // tampilan laporan siswa
    Route::get('/laporan-siswa', [GuruController::class, 'laporan'])->name('guru.laporan');

    // CRUD siswa
    Route::get('/kelas/{id}', [GuruController::class, 'showClass'])->name('guru.kelas.detail');
    Route::post('/tambah-siswa', [GuruController::class, 'storeStudent'])->name('guru.student.store');
    Route::put('/siswa/{id}', [GuruController::class, 'updateStudent'])->name('guru.student.update');
    Route::delete('/siswa/{id}', [GuruController::class, 'deleteStudent'])->name('guru.student.delete');
    
    // tampilan permainan
    Route::get('/main/{id}', [GameController::class, 'play'])->name('game.play');
    Route::get('/main/{id}/angka', [GameController::class, 'playAngka'])->name('game.play.angka');
    Route::get('/main/{id}/huruf', [GameController::class, 'playHuruf'])->name('game.play.huruf');
    Route::get('/main/{id}/hijaiyah', [GameController::class, 'playHijaiyah'])->name('game.play.hijaiyah');
    Route::get('/main/{id}/tambah', [GameController::class, 'playTambah'])->name('game.play.tambah');
    
    // simpan skor permainan
    Route::post('/save-score', [GameController::class, 'saveScore'])->name('game.save');
});