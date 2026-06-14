<?php

namespace App\Http\Controllers\Kurikulum;

use App\Http\Controllers\Controller;
use App\Models\PemetaanMengajar;
use App\Models\User;
use App\Models\MataPelajaran;
use App\Models\Kelas;
use Illuminate\Http\Request;

class PemetaanMengajarController extends Controller
{
    
    /**
     * DOKUMENTASI: Mengambil seluruh data pemetaan beserta data master pendukung untuk dropdown pilihan modal
     */
    public function index()
    {
        // DOKUMENTASI: Menggunakan Eager Loading ('with') untuk memuat data relasi sekaligus agar hemat query database
        $pemetaan = PemetaanMengajar::with(['guru', 'mataPelajaran', 'kelas'])
            ->orderBy('tahun_ajaran', 'desc')
            ->get();
        
        // DOKUMENTASI: Mengambil data master untuk dioper ke elemen <select> di dalam pop-up form
        $guru = User::where('role', 'guru')->orderBy('nama_lengkap', 'asc')->get();
        $mapel = MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

        return view('kurikulum.pemetaan.index', compact('pemetaan', 'guru', 'mapel', 'kelas'));
    }

    /**
     * DOKUMENTASI: Menyimpan kombinasi pemetaan mengajar baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'guru_id' => 'required|exists:users,id',
            'mapel_id' => 'required|exists:mata_pelajaran,id',
            'kelas_id' => 'required|exists:kelas,id',
            'semester' => 'required|string',
            'tahun_ajaran' => 'required|string|max:20',
        ]);

        // DOKUMENTASI: ATURAN BISNIS - Mengunci status_validasi awal secara otomatis sebagai 'draft'
        PemetaanMengajar::create(array_merge($request->all(), [
            'status_validasi' => 'draft'
        ]));

        return redirect()->route('kurikulum.pemetaan.index')->with('success', 'Pemetaan Mengajar Berhasil Disimpan');
    }

    /**
     * DOKUMENTASI: Memproses perubahan data pemetaan mengajar
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'guru_id' => 'required|exists:users,id',
            'mapel_id' => 'required|exists:mata_pelajaran,id',
            'kelas_id' => 'required|exists:kelas,id',
            'semester' => 'required|string',
            'tahun_ajaran' => 'required|string|max:20',
        ]);

        $pemetaan = PemetaanMengajar::findOrFail($id);
        
        // DOKUMENTASI: Mengizinkan perubahan data pemetaan tanpa mengganggu status validasi yang sudah berjalan
        $pemetaan->update($request->all());

        return redirect()->route('kurikulum.pemetaan.index')->with('success', 'Pemetaan Mengajar Berhasil Diperbarui');
    }

    /**
     * DOKUMENTASI: Menghapus data pemetaan mengajar
     */
    public function destroy($id)
    {
        $pemetaan = PemetaanMengajar::findOrFail($id);
        
        // DOKUMENTASI: ATURAN SISTEM - Mencegah penghapusan jika guru sudah terlanjur menginput nilai di dalamnya
        if ($pemetaan->nilaiKomponen()->exists()) {
            return redirect()->route('kurikulum.pemetaan.index')->with('error', 'Gagal Menghapus! Sudah ada komponen nilai yang masuk di pemetaan mengajar ini.');
        }

        $pemetaan->delete();
        return redirect()->route('kurikulum.pemetaan.index')->with('success', 'Pemetaan Mengajar Berhasil Dihapus');
    }

    
}