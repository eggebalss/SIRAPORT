<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\PemetaanMengajar;
use App\Models\Siswa;
use App\Models\NilaiKomponen;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\NilaiExport;

class NilaiController extends Controller
{
    /**
     * DOKUMENTASI: Menampilkan antarmuka tabel form input nilai siswa.
     */
    public function index($pemetaan_id)
    {
        // 1. Ambil data pemetaan untuk memastikan kelas apa yang sedang diakses
        $pemetaan = PemetaanMengajar::with(['kelas', 'mataPelajaran'])->findOrFail($pemetaan_id);

        // 2. KEAMANAN: Pastikan guru yang login hanya bisa mengakses pemetaannya sendiri
        if ($pemetaan->guru_id !== auth()->id()) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang di kelas ini.');
        }

        // 3. Ambil daftar seluruh siswa yang terdaftar di kelas tersebut
        $siswa = Siswa::where('kelas_id', $pemetaan->kelas_id)->orderBy('nama_siswa', 'asc')->get();

        // 4. Ambil data nilai yang mungkin SUDAH diinput sebelumnya (untuk fitur edit/draft)
        // Kita ubah formatnya menjadi collection berindeks siswa_id agar mudah dipanggil di Blade
        $nilaiSudahAda = NilaiKomponen::where('pemetaan_id', $pemetaan_id)
            ->get()
            ->keyBy('siswa_id');

        return view('guru.penilaian.index', compact('pemetaan', 'siswa', 'nilaiSudahAda'));
    }

    /**
     * DOKUMENTASI: Menyimpan/Memperbarui nilai puluhan siswa sekaligus (Mass Update/Create)
     */
    public function store(Request $request, $pemetaan_id)
    {
        $pemetaan = PemetaanMengajar::findOrFail($pemetaan_id);

        if (in_array($pemetaan->status_validasi, ['menunggu_validasi', 'disetujui'])) {
            return back()->with('error', 'Laporan sudah terkunci dan tidak bisa diubah.');
        }

        $dataNilai = $request->input('nilai', []);

        // ==========================================================
        // PENGATURAN BOBOT NILAI SMK (Ubah di sini jika ada revisi)
        // ==========================================================
        $bobot_tp = 0.50;   // 50% untuk total rata-rata TP
        $bobot_psas = 0.50; // 50% untuk total rata-rata PSAS
        // ==========================================================

        foreach ($dataNilai as $siswa_id => $n) {
            // 1. Ambil inputan angka, pastikan tidak error jika kosong
            $tp1_t1 = floatval($n['tp1_t1'] ?? 0);
            $tp1_t2 = floatval($n['tp1_t2'] ?? 0);
            $tp1_uh = floatval($n['tp1_uh'] ?? 0);
            
            $tp2_t1 = floatval($n['tp2_t1'] ?? 0);
            $tp2_t2 = floatval($n['tp2_t2'] ?? 0);
            $tp2_uh = floatval($n['tp2_uh'] ?? 0);
            
            $psas_uts = floatval($n['psas_uts'] ?? 0);
            $psas_uas = floatval($n['psas_uas'] ?? 0);

            // 2. Kalkulasi Rata-rata per Komponen
            $rata_tp1 = ($tp1_t1 + $tp1_t2 + $tp1_uh) / 3;
            $rata_tp2 = ($tp2_t1 + $tp2_t2 + $tp2_uh) / 3;
            $total_rata_tp = ($rata_tp1 + $rata_tp2) / 2;
            $total_rata_psas = ($psas_uts + $psas_uas) / 2;

            // 3. Eksekusi Perhitungan Nilai Akhir (50% + 50%)
            $nilai_akhir = ($total_rata_tp * $bobot_tp) + ($total_rata_psas * $bobot_psas);

            // 4. Simpan ke Database
            NilaiKomponen::updateOrCreate(
                ['pemetaan_id' => $pemetaan_id, 'siswa_id' => $siswa_id],
                [
                    'tp1_t1' => $tp1_t1, 'tp1_t2' => $tp1_t2, 'tp1_uh' => $tp1_uh,
                    'tp2_t1' => $tp2_t1, 'tp2_t2' => $tp2_t2, 'tp2_uh' => $tp2_uh,
                    'psas_uts' => $psas_uts, 'psas_uas' => $psas_uas,
                    'nilai_akhir' => round($nilai_akhir, 2)
                ]
            );
        }

        if ($request->input('action_type') === 'ajukan') {
            $pemetaan->update(['status_validasi' => 'menunggu_validasi']);
            return redirect()->route('guru.dashboard')->with('success', 'Nilai berhasil disimpan dan laporan telah diajukan ke Kurikulum!');
        }

        return back()->with('success', 'Draft Nilai Berhasil Disimpan!');
    }

    /**
     * DOKUMENTASI: Mengubah status menjadi menunggu validasi agar kurikulum bisa mengeceknya
     */
    public function ajukan($pemetaan_id)
    {
        $pemetaan = PemetaanMengajar::findOrFail($pemetaan_id);
        $pemetaan->update(['status_validasi' => 'menunggu_validasi']);

        return redirect()->route('guru.dashboard')->with('success', 'Laporan nilai berhasil diajukan ke Kurikulum!');
    }

    /**
     * DOKUMENTASI: Menampilkan halaman antara berupa daftar kelas dan mapel yang diampu oleh Guru.
     * Diakses sebelum masuk ke form pengisian nilai massal.
     */
    public function listKelas()
    {
        // Mengambil seluruh tugas mengajar milik guru yang sedang aktif login
        $kelasMengajar = PemetaanMengajar::with(['kelas', 'mataPelajaran'])
            ->where('guru_id', auth()->id())
            ->orderBy('tahun_ajaran', 'desc')
            ->get();

        return view('guru.penilaian.list_kelas', compact('kelasMengajar'));
    }

    public function exportExcel($pemetaan_id)
    {
        $pemetaan = PemetaanMengajar::with(['kelas', 'mataPelajaran', 'guru'])->findOrFail($pemetaan_id);
        
        // Pastikan hanya guru yang bersangkutan yang bisa mengunduh
        if ($pemetaan->guru_id !== auth()->id()) {
            abort(403, 'Akses Ditolak.');
        }

        $siswa = Siswa::where('kelas_id', $pemetaan->kelas_id)->orderBy('nama_siswa', 'asc')->get();
        $nilaiSudahAda = NilaiKomponen::where('pemetaan_id', $pemetaan_id)->get()->keyBy('siswa_id');

        $namaFile = 'Nilai_' . $pemetaan->kelas->nama_kelas . '_' . $pemetaan->mataPelajaran->nama_mapel . '.xlsx';

        return Excel::download(new NilaiExport($pemetaan, $siswa, $nilaiSudahAda), $namaFile);
    }
}