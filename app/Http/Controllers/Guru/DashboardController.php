<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\PemetaanMengajar;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * DOKUMENTASI: Menampilkan halaman ringkasan (Dashboard) utama untuk Guru yang sedang login.
     */
    public function index()
    {
        // 1. DOKUMENTASI SECURITY: Mengambil ID guru yang saat ini sedang aktif dalam sesi login
        $guruId = Auth::id();

        // 2. DOKUMENTASI DATA FETCH: Mengambil semua tugas mengajar milik guru ini di semester/tahun ajaran aktif
        // Eager loading ('with') memuat data kelas dan mata pelajaran sekaligus untuk optimasi query database
        $kelasMengajar = PemetaanMengajar::with(['kelas', 'mataPelajaran'])
            ->where('guru_id', $guruId)
            ->orderBy('tahun_ajaran', 'desc')
            ->get();

        // 3. DOKUMENTASI METRIKS DATA: Menghitung total kelas unik yang diampu untuk ditampilkan di kartu metrik dashboard
        $totalKelas = $kelasMengajar->unique('kelas_id')->count();

        // 4. DOKUMENTASI METRIKS DATA STATUS: Menghitung jumlah laporan berdasarkan status validasinya
        $totalDraft = $kelasMengajar->where('status_validasi', 'draft')->count();
        $totalPending = $kelasMengajar->where('status_validasi', 'menunggu_validasi')->count();
        $totalDisetujui = $kelasMengajar->where('status_validasi', 'disetujui')->count();

        // 5. Mengirim semua ringkasan data menuju file kompilasi view blade khusus guru
        return view('guru.dashboard', compact(
            'kelasMengajar', 
            'totalKelas', 
            'totalDraft', 
            'totalPending', 
            'totalDisetujui'
        ));
    }
}