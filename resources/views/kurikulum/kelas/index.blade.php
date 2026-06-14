@extends('layouts.app')
@section('title', 'Data Kelas')

@section('content')
<div class="bg-white rounded-lg shadow-sm border border-gray-100 relative">
    
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800">Daftar Kelas</h3>
        <button onclick="openModal('addModal')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            + Tambah Kelas
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-sm uppercase tracking-wider">
                    <th class="p-4 border-b font-medium w-24">No</th>
                    <th class="p-4 border-b font-medium">Nama Kelas</th>
                    <th class="p-4 border-b font-medium">Jurusan</th>
                    <th class="p-4 border-b font-medium">Wali Kelas</th>
                    <th class="p-4 border-b font-medium text-center w-48">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                @forelse($kelas as $index => $item)
                <tr class="hover:bg-gray-50 transition border-b border-gray-50 last:border-0">
                    <td class="p-4">{{ $index + 1 }}</td>
                    <td class="p-4 font-medium text-gray-900">{{ $item->nama_kelas }}</td>
                    <td class="p-4">{{ $item->jurusan->nama_jurusan ?? 'Tidak Ada Jurusan' }}</td>
                    <td class="p-4 text-gray-600">{{ $item->waliKelas->nama_lengkap ?? 'Belum Ditentukan' }}</td>
                    <td class="p-4 flex justify-center gap-2">
                        <button onclick="openEditModal({{ $item->id }}, '{{ $item->nama_kelas }}', {{ $item->jurusan_id }}, {{ $item->wali_kelas_id }})" class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded hover:bg-yellow-200 transition">Edit</button>
                        <button onclick="openDeleteModal({{ $item->id }})" class="px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 transition">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-8 text-center text-gray-400">Belum ada data kelas yang terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="addModal" class="fixed inset-0 z-50 hidden bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
        <h2 class="text-xl font-bold mb-6 text-gray-800">Tambahkan Data Kelas</h2>
        <form action="{{ route('kurikulum.kelas.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Kelas</label>
                    <input type="text" name="nama_kelas" placeholder="Contoh: X RPL 1" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Jurusan</label>
                    <select name="jurusan_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">-- Pilih Jurusan --</option>
                        @foreach($jurusan as $j)
                            <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Wali Kelas</label>
                    <select name="wali_kelas_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">-- Pilih Wali Kelas --</option>
                        @foreach($guru as $g)
                            <option value="{{ $g->id }}">{{ $g->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-8">
                <button type="submit" class="bg-[#24426b] hover:bg-[#1a3150] text-white px-6 py-2 rounded-lg font-medium shadow">Simpan</button>
                <button type="button" onclick="closeModal('addModal')" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-medium border border-gray-200">Batal</button>
            </div>
        </form>
    </div>
</div>

<div id="editModal" class="fixed inset-0 z-50 hidden bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
        <h2 class="text-xl font-bold mb-6 text-gray-800">Edit Data Kelas</h2>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Kelas</label>
                    <input type="text" id="edit_nama_kelas" name="nama_kelas" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Jurusan</label>
                    <select id="edit_jurusan_id" name="jurusan_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        @foreach($jurusan as $j)
                            <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Wali Kelas</label>
                    <select id="edit_wali_kelas_id" name="wali_kelas_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        @foreach($guru as $g)
                            <option value="{{ $g->id }}">{{ $g->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-8">
                <button type="submit" class="bg-[#24426b] hover:bg-[#1a3150] text-white px-6 py-2 rounded-lg font-medium shadow">Simpan Perubahan</button>
                <button type="button" onclick="closeModal('editModal')" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-medium border border-gray-200">Batal</button>
            </div>
        </form>
    </div>
</div>

<div id="deleteModal" class="fixed inset-0 z-50 hidden bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 text-center">
        <h2 class="text-xl font-bold mb-2 text-gray-800">Hapus Data Kelas</h2>
        <p class="text-gray-500 mb-8">Apakah anda yakin ingin menghapus kelas ini? Tindakan ini tidak dapat dibatalkan.</p>
        <form id="deleteForm" method="POST" class="flex justify-center gap-3">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-[#d32f2f] hover:bg-[#b71c1c] text-white px-8 py-2 rounded-lg font-medium shadow">Hapus</button>
            <button type="button" onclick="closeModal('deleteModal')" class="bg-white hover:bg-gray-50 text-gray-800 px-8 py-2 rounded-lg font-medium border border-gray-200">Batal</button>
        </form>
    </div>
</div>

@if(session('success'))
<div id="successModal" class="fixed inset-0 z-50 bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-xs p-8 flex flex-col items-center text-center">
        <div class="w-16 h-16 bg-emerald-500 rounded-full flex items-center justify-center mb-6 shadow-lg shadow-emerald-100">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h2 class="text-lg font-bold text-gray-900 mb-8">{{ session('success') }}</h2>
        <button onclick="closeModal('successModal')" class="bg-[#24426b] hover:bg-[#1a3150] text-white px-10 py-2.5 rounded-xl font-semibold shadow-md">OK</button>
    </div>
</div>
@endif

@if(session('error'))
<div id="errorModal" class="fixed inset-0 z-50 bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-xs p-8 flex flex-col items-center text-center">
        <div class="w-16 h-16 bg-red-500 rounded-full flex items-center justify-center mb-6 shadow-lg shadow-red-100">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
        </div>
        <h2 class="text-lg font-bold text-gray-900 mb-8">{{ session('error') }}</h2>
        <button onclick="closeModal('errorModal')" class="bg-red-600 hover:bg-red-700 text-white px-10 py-2.5 rounded-xl font-semibold shadow-md">Tutup</button>
    </div>
</div>
@endif

<script>
    // Fungsi umum untuk menghapus kelas 'hidden' pada CSS Tailwind agar modal muncul
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    // Fungsi umum untuk memunculkan kembali kelas 'hidden' agar modal tertutup
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

    /**
     * DOKUMENTASI DYNAMIC EDIT:
     * Mengambil data lama baris tabel melalui parameter onclick, menyuntikkannya ke input value form edit,
     * lalu mengubah atribut 'action' form agar mengarah ke ID rute update yang tepat.
     */
    function openEditModal(id, nama, jurusanId, waliKelasId) {
        document.getElementById('edit_nama_kelas').value = nama;
        document.getElementById('edit_jurusan_id').value = jurusanId;
        document.getElementById('edit_wali_kelas_id').value = waliKelasId;
        document.getElementById('editForm').action = '/kurikulum/kelas/' + id;
        openModal('editModal');
    }

    /**
     * DOKUMENTASI DYNAMIC DELETE:
     * Menyesuaikan parameter ID target penghapusan ke dalam atribut action form hapus sebelum modal dibuka.
     */
    function openDeleteModal(id) {
        document.getElementById('deleteForm').action = '/kurikulum/kelas/' + id;
        openModal('deleteModal');
    }
</script>
@endsection