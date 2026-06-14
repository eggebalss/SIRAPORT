<?php

namespace App\Http\Controllers\Kurikulum;

use App\Http\Controllers\Controller;
use App\Models\PemetaanMengajar;
use Illuminate\Http\Request;

class ValidasiController extends Controller
{
    /**
     * DOKUMENTASI: Menampilkan daftar laporan yang bukan 'draft' (sudah diajukan oleh guru).
     */
    public function index()
    {
        // Hanya mengambil pemetaan yang statusnya bukan draft (artinya sudah di-submit guru)
        $laporan = PemetaanMengajar::with(['guru', 'mataPelajaran', 'kelas'])
            ->where('status_validasi', '!=', 'draft')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('kurikulum.validasi.index', compact('laporan'));
    }

    /**
     * DOKUMENTASI: Menampilkan detail nilai di dalam laporan tersebut (Ikon Mata).
     */
    public function show($id)
    {
        // Menarik data pemetaan beserta seluruh relasi nilai komponen dan nama siswanya
        $pemetaan = PemetaanMengajar::with(['guru', 'mataPelajaran', 'kelas', 'nilaiKomponen.siswa'])
            ->findOrFail($id);

        return view('kurikulum.validasi.show', compact('pemetaan'));
    }

    /**
     * DOKUMENTASI: Aksi menyetujui laporan nilai.
     */
    public function approve($id)
    {
        $pemetaan = PemetaanMengajar::findOrFail($id);
        $pemetaan->update([
            'status_validasi' => 'disetujui',
            'catatan_revisi' => null // Kosongkan catatan revisi jika disetujui
        ]);

        return redirect()->route('kurikulum.validasi.index')->with('success', 'Laporan Nilai Berhasil Divalidasi');
    }

    /**
     * DOKUMENTASI: Aksi menolak laporan beserta alasan revisinya.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_revisi' => 'required|string'
        ]);

        $pemetaan = PemetaanMengajar::findOrFail($id);
        $pemetaan->update([
            'status_validasi' => 'ditolak', // atau 'revisi' tergantung penamaan di database Anda
            'catatan_revisi' => $request->catatan_revisi
        ]);

        return redirect()->route('kurikulum.validasi.index')->with('success', 'Laporan Nilai Dikembalikan ke Guru untuk Direvisi');
    }

    /**
     * DOKUMENTASI: Membatalkan nilai yang sudah disetujui agar bisa direvisi guru
     */
    public function cancel(Request $request, $id)
    {
        $request->validate([
            'catatan_revisi' => 'required|string'
        ]);

        $pemetaan = PemetaanMengajar::findOrFail($id);
        
        // Ubah status kembali menjadi ditolak agar gembok di sisi guru terbuka
        $pemetaan->update([
            'status_validasi' => 'ditolak',
            'catatan_revisi' => 'PEMBATALAN VALIDASI: ' . $request->catatan_revisi
        ]);

        return redirect()->route('kurikulum.validasi.index')->with('success', 'Validasi berhasil dibatalkan. Akses edit nilai telah dikembalikan ke Guru.');
    }
}