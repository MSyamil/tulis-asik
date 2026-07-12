<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Score;
use App\Models\Student;

class GameController extends Controller
{
    /**
     * Helper: Mengembalikan objek Student asli atau objek Guest sementara (stdClass).
     * Dipakai oleh semua method game agar tidak ada duplikasi kode.
     */
    private function resolveStudent($id)
    {
        if ($id === 'guest') {
            $guest = new \stdClass();
            $guest->id = 'guest';
            $guest->name = 'Tamu';
            $guest->gender = 'L';
            $guest->total_stars = 0;
            $guest->current_level = 0;
            $guest->class_id = 0;
            return $guest;
        }

        return Student::findOrFail($id);
    }

    // Menerima parameter $id (ID Siswa yang dipilih Guru, atau 'guest')
    // Menampilkan menu pilihan game (Game Selector Hub)
    public function play($id)
    {
        $student = $this->resolveStudent($id);
        return view('guru.game_select', compact('student'));
    }

    // Game Menulis Angka
    public function playAngka($id)
    {
        $student = $this->resolveStudent($id);
        return view('guru.play_angka', compact('student'));
    }

    // Game Menulis Huruf A-Z
    public function playHuruf($id)
    {
        $student = $this->resolveStudent($id);
        return view('guru.play_huruf', compact('student'));
    }

    // Game Menulis Huruf Hijaiyah
    public function playHijaiyah($id)
    {
        $student = $this->resolveStudent($id);
        return view('guru.play_hijaiyah', compact('student'));
    }

    // Game Berhitung Ceria (Tambah-tambahan)
    public function playTambah($id)
    {
        $student = $this->resolveStudent($id);
        return view('guru.play_tambah', compact('student'));
    }

    public function saveScore(Request $request)
    {
        // Guest: skip penyimpanan database, kembalikan response sukses palsu
        if ($request->student_id === 'guest' || $request->student_id === 0) {
            return response()->json([
                'success' => true,
                'new_total_stars' => 0
            ]);
        }

        $request->validate([
            'student_id' => 'required|integer', // Wajib ada ID siswa
            'level' => 'required|string',
            'stars' => 'required|integer|min:1|max:3'
        ]);

        $student = Student::find($request->student_id);

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Siswa tidak ditemukan'], 404);
        }

        // 1. Simpan Skor
        Score::create([
            'student_id' => $request->student_id,
            'level_number' => $request->level,
            'stars' => $request->stars
        ]);

        // 2. Update total bintang & level siswa
        $student->increment('total_stars', $request->stars);
        
        // Ekstrak angka dari level jika ada (misal: "Angka 5" -> 5, "5" -> 5)
        $levelVal = 0;
        if (preg_match('/\d+/', $request->level, $matches)) {
            $levelVal = (int) $matches[0];
        } elseif (is_numeric($request->level)) {
            $levelVal = (int) $request->level;
        }

        if ($levelVal > $student->current_level) {
            $student->update(['current_level' => $levelVal]);
        }

        return response()->json([
            'success' => true, 
            'new_total_stars' => $student->total_stars
        ]);
    }
}