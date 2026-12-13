<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use Carbon\Carbon; // Tambahkan ini untuk memanipulasi tanggal

class AuthController extends Controller
{
    // --- LOGIN SISWA (ORANG TUA) ---
    public function loginSiswa(Request $request)
    {
        $request->validate([
            'childName' => 'required|string'
        ]);

        $student = Student::where('name', $request->childName)->first();

        if (!$student) {
            $matches = Student::whereRaw('LOWER(name) = LOWER(?)', [$request->childName])
                ->limit(2)
                ->get();

            if ($matches->count() === 1) {
                $student = $matches->first();
            }
        }

        if ($student) {
            session(['student_id' => $student->id]);
            session(['student_name' => $student->name]);
            
            return redirect()->route('ortu.dashboard')->with('success', 'Selamat datang, ' . $student->name);
        }

        return back()->with('error', 'Nama siswa tidak ditemukan. Hubungi Guru untuk mendaftar.');
    }

    // --- LOGIN GURU ---
    public function loginGuru(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->route('guru.dashboard');
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    // --- LOGOUT ---
    public function logout(Request $request)
    {
        if (session()->has('student_id')) {
            session()->forget(['student_id', 'student_name']);
            return redirect()->route('login');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // --- DASHBOARD ORTU (DATA LAPORAN DARI DATABASE) ---
    public function dashboardOrtu()
    {
        // 1. Ambil ID Siswa dari session
        $studentId = session('student_id');

        // 2. Ambil data siswa lengkap dengan history skor-nya
        // Kita urutkan skor dari yang paling baru (descending)
        $student = Student::with(['scores' => function($q) {
            $q->orderBy('created_at', 'desc');
        }])->find($studentId);

        // Validasi keamanan: Jika siswa dihapus tapi session masih nyangkut
        if (!$student) {
            session()->forget(['student_id', 'student_name']);
            return redirect()->route('login')->with('error', 'Data siswa tidak ditemukan.');
        }

        // 3. Kelompokkan skor berdasarkan Bulan & Tahun
        // Hasilnya: ["November 2025" => [Score1, Score2], "Oktober 2025" => [...]]
        // Ini memudahkan kita membuat tampilan Accordion per bulan di View nanti.
        $monthlyScores = $student->scores->groupBy(function($score) {
            // Mengubah timestamp jadi format "NamaBulan Tahun" (English default)
            return $score->created_at->format('F Y'); 
        });

        // 4. Kirim data ($student dan $monthlyScores) ke View
        return view('ortu.dashboard', compact('student', 'monthlyScores'));
    }
}