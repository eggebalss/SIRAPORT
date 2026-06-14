<?php

namespace App\Http\Controllers\Kurikulum;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\User;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        // Mengambil semua data kelas beserta data relasinya (Eager Loading)
        $kelas = Kelas::with(['jurusan', 'waliKelas'])->orderBy('nama_kelas', 'asc')->get();
        
        // Mengambil data Jurusan & Guru untuk pilihan di form pop-up
        $jurusan = Jurusan::orderBy('nama_jurusan', 'asc')->get();
        $guru = User::where('role', 'guru')->orderBy('nama_lengkap', 'asc')->get();

        return view('kurikulum.kelas.index', compact('kelas', 'jurusan', 'guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'jurusan_id' => 'required|exists:jurusan,id', // Memastikan ID jurusan valid di db
            'wali_kelas_id' => 'required|exists:users,id', // Memastikan ID guru valid di db
        ]);

        Kelas::create($request->all());

        return redirect()->route('kurikulum.kelas.index')->with('success', 'Data Kelas Berhasil Ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'jurusan_id' => 'required|exists:jurusan,id',
            'wali_kelas_id' => 'required|exists:users,id',
        ]);

        $kelas = Kelas::findOrFail($id);
        $kelas->update($request->all());

        return redirect()->route('kurikulum.kelas.index')->with('success', 'Data Kelas Berhasil Diperbarui');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        
        // Aturan Bisnis: Jangan hapus kelas jika sudah ada siswanya
        if ($kelas->siswa()->exists()) {
            return redirect()->route('kurikulum.kelas.index')->with('error', 'Gagal Menghapus! Kelas masih memiliki data siswa di dalamnya.');
        }

        $kelas->delete();
        return redirect()->route('kurikulum.kelas.index')->with('success', 'Data Kelas Berhasil Dihapus');
    }
}