<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassModel; // Pastikan nama model sesuai yang dibuat
use App\Models\Student;

class GuruController extends Controller
{
    // Halaman Dashboard Guru (Daftar Kelas) - Pengganti 'kelas.html'
    public function index()
    {
        // Ambil semua kelas beserta jumlah siswanya
        $classes = ClassModel::withCount('students')->get();
        return view('guru.dashboard', compact('classes'));
    }

    // Halaman Detail Kelas (Daftar Siswa) - Pengganti 'profil.html'
    public function showClass($id)
    {
        $class = ClassModel::with('students')->findOrFail($id);
        return view('guru.kelas', compact('class'));
    }

    // Halaman Laporan Siswa - Pengganti 'laporan_guru.html'
    public function laporan()
    {
        // Ambil data kelas A dan B (atau semua kelas) beserta siswa & skornya
        // Kita load relasi 'scores' untuk menghitung statistik jika perlu
        $classes = ClassModel::with(['students.scores'])->get();
        
        return view('guru.laporan', compact('classes'));
    }

    // Fitur Tambah Kelas Baru (Opsional, dari tombol '+')
    public function storeClass(Request $request)
    {
        $request->validate(['name' => 'required']);
        
        ClassModel::create([
            'name' => $request->name
        ]);

        return back()->with('success', 'Kelas berhasil ditambahkan!');
    }

    // 1. UPDATE (RENAME) KELAS
    public function updateClass(Request $request, $id)
    {
        $request->validate(['name' => 'required|string|max:50']);
        
        $class = ClassModel::findOrFail($id);
        $class->update([
            'name' => $request->name
        ]);

        return back()->with('success', 'Nama kelas berhasil diubah!');
    }

    // 2. DELETE KELAS
    public function deleteClass($id)
    {
        $class = ClassModel::findOrFail($id);
        
        // Hapus kelas (Siswa & Skor otomatis terhapus karena on cascade delete di migration)
        $class->delete();

        return back()->with('success', 'Kelas berhasil dihapus!');
    }

    // Fitur Tambah Siswa
    public function storeStudent(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'gender' => 'required|in:L,P',
            'class_id' => 'required|exists:classes,id' // Pastikan ID kelas valid
        ]);

        Student::create([
            'class_id' => $request->class_id,
            'name' => $request->name,
            'gender' => $request->gender,
            'total_stars' => 0,
            'current_level' => 0
        ]);

        return back()->with('success', 'Siswa berhasil ditambahkan!');
    }

    // UPDATE SISWA
    public function updateStudent(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'gender' => 'required|in:L,P',
        ]);

        $student = Student::findOrFail($id);
        $student->update([
            'name' => $request->name,
            'gender' => $request->gender
        ]);

        return back()->with('success', 'Data siswa berhasil diperbarui!');
    }

    // DELETE SISWA
    public function deleteStudent($id)
    {
        $student = Student::findOrFail($id);
        $student->delete(); // Skor/Nilai otomatis terhapus jika settingan database cascade

        return back()->with('success', 'Siswa berhasil dihapus!');
    }
}