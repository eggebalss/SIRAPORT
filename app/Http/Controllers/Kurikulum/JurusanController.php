<?php

namespace App\Http\Controllers\Kurikulum;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{

    public function index()
    {
        $jurusan = Jurusan::orderBy('nama_jurusan', 'asc')->get();
        return view('kurikulum.jurusan.index', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255|unique:jurusan,nama_jurusan',
        ]);

        Jurusan::create($request->all());

        return redirect()->route('kurikulum.jurusan.index')->with('success', 'Data Jurusan Berhasil Ditambahkan');
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255|unique:jurusan,nama_jurusan,'.$id,
        ]);

        $jurusan = Jurusan::findOrFail($id);
        $jurusan->update($request->all());

        return redirect()->route('kurikulum.jurusan.index')->with('success', 'Data Jurusan Berhasil Diperbarui');
    }

    public function destroy($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        
        // Aturan Sistem Opsional: Pastikan jurusan tidak sedang dipakai di tabel kelas sebelum dihapus
        if ($jurusan->kelas()->exists()) {
            return redirect()->route('kurikulum.jurusan.index')->with('error', 'Gagal Menghapus! Jurusan masih digunakan oleh data kelas.');
        }

        $jurusan->delete();
        return redirect()->route('kurikulum.jurusan.index')->with('success', 'Data Jurusan Berhasil Dihapus');
    }
}