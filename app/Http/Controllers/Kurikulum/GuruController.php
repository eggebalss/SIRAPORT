<?php

namespace App\Http\Controllers\Kurikulum;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    public function index()
    {
        // Hanya mengambil data user yang ber-role 'guru'
        $guru = User::where('role', 'guru')->orderBy('nama_lengkap', 'asc')->get();
        return view('kurikulum.guru.index', compact('guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'role' => 'guru', // Mengunci role secara otomatis sebagai guru
            'password' => Hash::make($request->password), // Enkripsi password demi keamanan
        ]);

        return redirect()->route('kurikulum.guru.index')->with('success', 'Data Guru Berhasil Ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,'.$id,
            'password' => 'nullable|string|min:6', // Password opsional saat edit
        ]);

        $guru = User::findOrFail($id);
        
        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
        ];

        // Jika form password diisi, enkripsi dan masukkan ke array data
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $guru->update($data);

        return redirect()->route('kurikulum.guru.index')->with('success', 'Data Guru Berhasil Diperbarui');
    }

    public function destroy($id)
    {
        $guru = User::findOrFail($id);
        $guru->delete();

        return redirect()->route('kurikulum.guru.index')->with('success', 'Data Guru Berhasil Dihapus');
    }
}
