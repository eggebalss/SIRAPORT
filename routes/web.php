<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController; // Dipanggil di atas agar penulisan rute login/logout lebih singkat

Route::get('/', function () {
    // 1. Cek apakah pengguna SUDAH login
    if (Auth::check()) {
        // 2. Jika sudah, cek rolenya dan arahkan ke ruangan yang benar
        if (Auth::user()->role === 'kurikulum') {
            return redirect()->route('kurikulum.dashboard');
        } elseif (Auth::user()->role === 'guru') {
            return redirect()->route('guru.dashboard');
        }
    }
    
    // 3. Jika BELUM login, baru lempar ke halaman login
    return redirect()->route('login'); 
});

// ==========================================
// RUTE PUBLIK (Hanya bisa diakses jika BELUM login)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.post');
});

// ==========================================
// RUTE TERPROTEKSI (Wajib Login)
// ==========================================
Route::middleware('auth')->group(function () {
    
    // Rute Logout 
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

    // ==========================================
    // GRUP RUTE ADMIN (KURIKULUM)
    // ==========================================
    Route::prefix('kurikulum')->name('kurikulum.')->group(function () {
    
        Route::get('/dashboard', [App\Http\Controllers\Kurikulum\DashboardController::class, 'index'])->name('dashboard');
        
        // --- Rute CRUD Mata Pelajaran ---
        Route::get('/mata-pelajaran', [App\Http\Controllers\Kurikulum\MataPelajaranController::class, 'index'])->name('mapel.index');
        
        //CRUD MAPEL
        Route::post('/mata-pelajaran', [App\Http\Controllers\Kurikulum\MataPelajaranController::class, 'store'])->name('mapel.store');
        Route::put('/mata-pelajaran/{id}', [App\Http\Controllers\Kurikulum\MataPelajaranController::class, 'update'])->name('mapel.update');
        Route::delete('/mata-pelajaran/{id}', [App\Http\Controllers\Kurikulum\MataPelajaranController::class, 'destroy'])->name('mapel.destroy');
        //CRUD Jurusan
        Route::get('/jurusan', [App\Http\Controllers\Kurikulum\JurusanController::class, 'index'])->name('jurusan.index');
        Route::post('/jurusan', [App\Http\Controllers\Kurikulum\JurusanController::class, 'store'])->name('jurusan.store');
        Route::put('/jurusan/{id}', [App\Http\Controllers\Kurikulum\JurusanController::class, 'update'])->name('jurusan.update');
        Route::delete('/jurusan/{id}', [App\Http\Controllers\Kurikulum\JurusanController::class, 'destroy'])->name('jurusan.destroy');
        //CRUD Guru
        Route::get('/guru', [App\Http\Controllers\Kurikulum\GuruController::class, 'index'])->name('guru.index');
        Route::post('/guru', [App\Http\Controllers\Kurikulum\GuruController::class, 'store'])->name('guru.store');
        Route::put('/guru/{id}', [App\Http\Controllers\Kurikulum\GuruController::class, 'update'])->name('guru.update');
        Route::delete('/guru/{id}', [App\Http\Controllers\Kurikulum\GuruController::class, 'destroy'])->name('guru.destroy');
        //CRUD Kelas
        Route::get('/kelas', [App\Http\Controllers\Kurikulum\KelasController::class, 'index'])->name('kelas.index');
        Route::post('/kelas', [App\Http\Controllers\Kurikulum\KelasController::class, 'store'])->name('kelas.store');
        Route::put('/kelas/{id}', [App\Http\Controllers\Kurikulum\KelasController::class, 'update'])->name('kelas.update');
        Route::delete('/kelas/{id}', [App\Http\Controllers\Kurikulum\KelasController::class, 'destroy'])->name('kelas.destroy');
        //CRUD Siswa
        Route::get('/siswa', [App\Http\Controllers\Kurikulum\SiswaController::class, 'index'])->name('siswa.index');
        Route::post('/siswa', [App\Http\Controllers\Kurikulum\SiswaController::class, 'store'])->name('siswa.store');
        Route::put('/siswa/{id}', [App\Http\Controllers\Kurikulum\SiswaController::class, 'update'])->name('siswa.update');
        Route::delete('/siswa/{id}', [App\Http\Controllers\Kurikulum\SiswaController::class, 'destroy'])->name('siswa.destroy');


        //CRUD Pemetaan Mengajar
        Route::get('/pemetaan', [App\Http\Controllers\Kurikulum\PemetaanMengajarController::class, 'index'])->name('pemetaan.index');
        Route::post('/pemetaan', [App\Http\Controllers\Kurikulum\PemetaanMengajarController::class, 'store'])->name('pemetaan.store');
        Route::put('/pemetaan/{id}', [App\Http\Controllers\Kurikulum\PemetaanMengajarController::class, 'update'])->name('pemetaan.update');
        Route::delete('/pemetaan/{id}', [App\Http\Controllers\Kurikulum\PemetaanMengajarController::class, 'destroy'])->name('pemetaan.destroy');
        // DOKUMENTASI: Rute untuk Modul Validasi Data
        Route::get('/validasi', [App\Http\Controllers\Kurikulum\ValidasiController::class, 'index'])->name('validasi.index');
        Route::get('/validasi/{id}', [App\Http\Controllers\Kurikulum\ValidasiController::class, 'show'])->name('validasi.show');
    
        // DOKUMENTASI: Rute Aksi Tombol Validasi & Tolak
        Route::post('/validasi/{id}/approve', [App\Http\Controllers\Kurikulum\ValidasiController::class, 'approve'])->name('validasi.approve');
        Route::post('/validasi/{id}/reject', [App\Http\Controllers\Kurikulum\ValidasiController::class, 'reject'])->name('validasi.reject');

        // DOKUMENTASI: Rute baru untuk membatalkan validasi
    Route::post('/validasi/{id}/cancel', [App\Http\Controllers\Kurikulum\ValidasiController::class, 'cancel'])->name('validasi.cancel');

        // DOKUMENTASI: Rute untuk Download Template Import Siswa
        Route::get('/siswa/format-import', [App\Http\Controllers\Kurikulum\SiswaController::class, 'downloadFormat'])->name('siswa.format');
        Route::post('/siswa/import', [App\Http\Controllers\Kurikulum\SiswaController::class, 'importExcel'])->name('siswa.import');
        // Tambahkan rute kurikulum lainnya di sini...
    });

    // ==========================================
    // GRUP RUTE PENDIDIK (GURU)
    // ==========================================
    Route::prefix('guru')->name('guru.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Guru\DashboardController::class, 'index'])->name('dashboard');

        // DOKUMENTASI: Rute Baru untuk Halaman Antara (Daftar Kelas Penilaian)
        Route::get('/penilaian', [App\Http\Controllers\Guru\NilaiController::class, 'listKelas'])->name('penilaian.kelas');

        // DOKUMENTASI: Rute Modul Penilaian
        // Menggunakan parameter {pemetaan_id} agar sistem tahu kelas & mapel mana yang sedang dinilai
        Route::get('/penilaian/{pemetaan_id}', [App\Http\Controllers\Guru\NilaiController::class, 'index'])->name('penilaian.index');
        Route::post('/penilaian/{pemetaan_id}', [App\Http\Controllers\Guru\NilaiController::class, 'store'])->name('penilaian.store');
    
         // DOKUMENTASI: Rute untuk tombol "Ajukan Laporan" (Mengunci nilai dari edit)
        Route::post('/penilaian/{pemetaan_id}/ajukan', [App\Http\Controllers\Guru\NilaiController::class, 'ajukan'])->name('penilaian.ajukan');
        
        Route::get('/penilaian/{pemetaan_id}/export', [App\Http\Controllers\Guru\NilaiController::class, 'exportExcel'])->name('penilaian.export');

        // DOKUMENTASI: Rute Menu Cetak Rapor
        Route::get('/rapor', [App\Http\Controllers\Guru\RaporController::class, 'index'])->name('rapor.index');
        Route::get('/rapor/{pemetaan_id}', [App\Http\Controllers\Guru\RaporController::class, 'show'])->name('rapor.show');
        Route::get('/rapor/{pemetaan_id}/cetak', [App\Http\Controllers\Guru\RaporController::class, 'cetak'])->name('rapor.cetak');
        // Tambahkan rute guru lainnya di sini...
    });

});