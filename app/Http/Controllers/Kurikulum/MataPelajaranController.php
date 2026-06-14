<?php
namespace App\Http\Controllers\Kurikulum;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $mapel = MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        return view('kurikulum.mapel.index', compact('mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'skm' => 'required|numeric|min:0|max:100',
        ]);

        MataPelajaran::create($request->all());

        // Mengirim pesan sukses ke session
        return redirect()->route('kurikulum.mapel.index')->with('success', 'Data Pelajaran Berhasil Ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'skm' => 'required|numeric|min:0|max:100',
        ]);

        $mapel = MataPelajaran::findOrFail($id);
        $mapel->update($request->all());

        return redirect()->route('kurikulum.mapel.index')->with('success', 'Data Pelajaran Berhasil Diperbarui');
    }

    public function destroy($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $mapel->delete();

        return redirect()->route('kurikulum.mapel.index')->with('success', 'Data Pelajaran Berhasil Dihapus');
    }
}