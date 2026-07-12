<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSiswa
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pindahkan logika pengecekan dari Controller ke sini
        if (!session()->has('student_id')) {
            // Kalau tidak ada sesi siswa, tendang ke login dengan pesan error
            return redirect('/')->with('error', 'Silakan masukkan nama anak terlebih dahulu!');
        }

        // Kalau aman, silakan lanjut
        return $next($request);
    }
}