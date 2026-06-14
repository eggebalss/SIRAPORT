<?php

namespace App\Http\Controllers\Kurikulum;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SiswaImport;
use App\Exports\TemplateSiswaExport;

class SiswaController extends Controller
{
    /**
     * DOKUMENTASI: Menampilkan data siswa beserta pilihan kelas untuk dropdown form pop-up
     */
    public function index()
    {
        // DOKUMENTASI: Eager Loading ('with') digunakan untuk menghemat query saat memanggil relasi nama kelas siswa
        $siswa = Siswa::with('kelas')->orderBy('nama_siswa', 'asc')->get();
        
        // DOKUMENTASI: Mengambil data master kelas untuk dijadikan opsi pilihan pada form select modal
        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

        return view('kurikulum.siswa.index', compact('siswa', 'kelas'));
    }

    /**
     * DOKUMENTASI: Menyimpan record data siswa baru ke database
     */
    public function store(Request $request)
    {
        // DOKUMENTASI: Validasi ketat untuk menjamin keunikan NIS siswa dan memastikan kelas_id benar-benar ada
        $request->validate([
            'nis' => 'required|string|max:50|unique:siswa,nis',
            'nama_siswa' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        Siswa::create($request->all());

        return redirect()->route('kurikulum.siswa.index')->with('success', 'Data Siswa Berhasil Ditambahkan');
    }

    public function downloadFormat()
    {
        return Excel::download(new TemplateSiswaExport, 'Format_Import_Siswa.xlsx');
    }

    /**
     * DOKUMENTASI: Memproses perubahan data siswa berdasarkan ID target
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nis' => 'required|string|max:50|unique:siswa,nis,' . $id,
            'nama_siswa' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update($request->all());

        return redirect()->route('kurikulum.siswa.index')->with('success', 'Data Siswa Berhasil Diperbarui');
    }

    /**
     * DOKUMENTASI: Menghapus data siswa dari sistem
     */
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('kurikulum.siswa.index')->with('success', 'Data Siswa Berhasil Dihapus');
    }

    /**
     * DOKUMENTASI: Memproses file Excel yang diunggah dan menyimpannya ke database
     */
    public function importExcel(Request $request)
    {
        // Validasi: Pastikan yang diunggah benar-benar file Excel dan tidak lebih dari 2MB
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            // Jalankan perintah import menggunakan file SiswaImport yang tadi kita setting
            Excel::import(new SiswaImport, $request->file('file_excel'));
            
            // Jika berhasil, kembalikan dengan pesan sukses hijau
            return back()->with('success', 'Berhasil! Data siswa dari Excel telah diimpor/diperbarui.');
            
        } catch (\Exception $e) {
            // Jika ada error sistem atau format salah, tangkap dan tampilkan pesan error
            return back()->with('error', 'Gagal mengimpor data. Pastikan format kolom Excel sudah benar. (Detail: ' . $e->getMessage() . ')');
        }
    }
}