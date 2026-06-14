<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\PemetaanMengajar;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\NilaiKomponen;
use Illuminate\Http\Request;

class RaporController extends Controller
{
    /**
     * DOKUMENTASI: Menampilkan daftar kelas binaan (Wali Kelas)
     * Jika guru bukan wali kelas, halaman index akan menampilkan pesan kosong/terkunci
     */
    public function index()
    {
        // Ambil data kelas binaan. Jika bukan wali kelas, koleksi ini akan kosong
        $daftarKelasWali = Kelas::where('wali_kelas_id', auth()->id())->get();

        return view('guru.rapor.index', compact('daftarKelasWali'));
    }

    /**
     * DOKUMENTASI: Menampilkan pratinjau kumpulan nilai semua murid & semua mapel (Ledger)
     * PERBAIKAN: Mengubah parameter dari $pemetaan_id menjadi $kelas_id sesuai alur Wali Kelas
     */
    public function show($kelas_id)
    {
        $kelas = Kelas::findOrFail($kelas_id);

        // Keamanan Keamanan: Pastikan guru yang login benar-benar Wali Kelas di kelas tersebut
        if ($kelas->wali_kelas_id !== auth()->id()) {
            abort(403, 'Akses Ditolak. Anda bukan wali kelas di kelas ini.');
        }

        // 1. Ambil semua murid yang terdaftar di kelas binaan ini
        $siswa = Siswa::where('kelas_id', $kelas_id)->orderBy('nama_siswa', 'asc')->get();

        // 2. Ambil semua mata pelajaran yang diajarkan di kelas ini (lewat pemetaan mengajar)
        $semuaMapelDiKelas = PemetaanMengajar::with('mataPelajaran')
            ->where('kelas_id', $kelas_id)
            ->get();

        // 3. Tarik semua baris nilai dari pemetaan tersebut untuk dirajut ke tabel matriks silang
        $pemetaanIds = $semuaMapelDiKelas->pluck('id');
        $kumpulanNilai = NilaiKomponen::whereIn('pemetaan_id', $pemetaanIds)->get();

        // KUNCI PERBAIKAN: Mengirimkan seluruh variabel yang dibutuhkan oleh matriks tabel di blade
        return view('guru.rapor.show', compact('kelas', 'siswa', 'semuaMapelDiKelas', 'kumpulanNilai'));
    }

    /**
     * DOKUMENTASI: Menampilkan halaman cetak/bersih khusus untuk A4 Lanskap (Print / Save PDF)
     * PERBAIKAN: Mengubah logika cetak sekelas dari sudut pandang Wali Kelas
     */
    public function cetak($kelas_id)
    {
        $kelas = Kelas::findOrFail($kelas_id);

        if ($kelas->wali_kelas_id !== auth()->id()) {
            abort(403, 'Akses Ditolak.');
        }

        $siswa = Siswa::where('kelas_id', $kelas_id)->orderBy('nama_siswa', 'asc')->get();
        
        $semuaMapelDiKelas = PemetaanMengajar::with('mataPelajaran')
            ->where('kelas_id', $kelas_id)
            ->get();

        // Validasi Aturan: Cek apakah ada mapel di kelas ini yang belum disetujui kurikulum
        // Wali kelas hanya bisa mencetak ledger jika semua guru mapel sudah beres divalidasi
        foreach ($semuaMapelDiKelas as $pm) {
            if ($pm->status_validasi !== 'disetujui') {
                return back()->with('error', 'Gagal Cetak! Masih ada Mata Pelajaran yang nilainya belum divalidasi oleh Waka Kurikulum.');
            }
        }

        $pemetaanIds = $semuaMapelDiKelas->pluck('id');
        $kumpulanNilai = NilaiKomponen::whereIn('pemetaan_id', $pemetaanIds)->get();

        return view('guru.rapor.cetak_rapor', compact('kelas', 'siswa', 'semuaMapelDiKelas', 'kumpulanNilai'));
    }
}