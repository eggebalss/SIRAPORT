@extends('layouts.app')
@section('title', 'Data Jurusan')

@section('content')
<div class="bg-white rounded-lg shadow-sm border border-gray-100 relative">
    
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800">Daftar Jurusan</h3>
        <button onclick="openModal('addModal')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            + Tambah Jurusan
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-sm uppercase tracking-wider">
                    <th class="p-4 border-b font-medium w-24">No</th>
                    <th class="p-4 border-b font-medium">Nama Jurusan</th>
                    <th class="p-4 border-b font-medium text-center w-48">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                @forelse($jurusan as $index => $item)
                <tr class="hover:bg-gray-50 transition border-b border-gray-50 last:border-0">
                    <td class="p-4">{{ $index + 1 }}</td>
                    <td class="p-4 font-medium text-gray-900">{{ $item->nama_jurusan }}</td>
                    <td class="p-4 flex justify-center gap-2">
                        <button onclick="openEditModal({{ $item->id }}, '{{ $item->nama_jurusan }}')" class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded hover:bg-yellow-200 transition">Edit</button>
                        
                        <button onclick="openDeleteModal({{ $item->id }})" class="px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 transition">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="p-8 text-center text-gray-400">Belum ada data jurusan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="addModal" class="fixed inset-0 z-50 hidden bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
        <h2 class="text-xl font-bold mb-6 text-gray-800">Tambahkan Data Jurusan</h2>
        <form action="{{ route('kurikulum.jurusan.store') }}" method="POST">
            @csrf
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Jurusan</label>
                <input type="text" name="nama_jurusan" placeholder="Misal: Rekayasa Perangkat Lunak" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                
                @error('nama_jurusan')
                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                @enderror
            </div>
            <div class="flex justify-end gap-3 mt-8">
                <button type="submit" class="bg-[#24426b] hover:bg-[#1a3150] text-white px-6 py-2 rounded-lg font-medium shadow">Simpan</button>
                <button type="button" onclick="closeModal('addModal')" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-medium shadow-sm border border-gray-200">Batal</button>
            </div>
        </form>
    </div>
</div>

<div id="editModal" class="fixed inset-0 z-50 hidden bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
        <h2 class="text-xl font-bold mb-6 text-gray-800">Edit Data Jurusan</h2>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Jurusan</label>
                <input type="text" id="edit_nama_jurusan" name="nama_jurusan" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div class="flex justify-end gap-3 mt-8">
                <button type="submit" class="bg-[#24426b] hover:bg-[#1a3150] text-white px-6 py-2 rounded-lg font-medium shadow">Simpan Perubahan</button>
                <button type="button" onclick="closeModal('editModal')" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-medium shadow-sm border border-gray-200">Batal</button>
            </div>
        </form>
    </div>
</div>

<div id="deleteModal" class="fixed inset-0 z-50 hidden bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 text-center">
        <h2 class="text-xl font-bold mb-2 text-gray-800">Hapus Item Data Jurusan</h2>
        <p class="text-gray-500 mb-8">Apakah anda yakin untuk menghapus item? Tindakan ini tidak dapat dibatalkan.</p>
        
        <form id="deleteForm" method="POST" class="flex justify-center gap-3">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-[#d32f2f] hover:bg-[#b71c1c] text-white px-8 py-2 rounded-lg font-medium shadow">Hapus</button>
            <button type="button" onclick="closeModal('deleteModal')" class="bg-white hover:bg-gray-50 text-gray-800 px-8 py-2 rounded-lg font-medium shadow-sm border border-gray-200">Batal</button>
        </form>
    </div>
</div>

@if(session('success'))
<div id="successModal" class="fixed inset-0 z-50 bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-xs p-8 flex flex-col items-center text-center">
        <div class="w-16 h-16 bg-emerald-500 rounded-full flex items-center justify-center mb-6 shadow-lg shadow-emerald-100">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <h2 class="text-lg font-bold text-gray-900 mb-8">
            {{ session('success') }}
        </h2>
        <button onclick="closeModal('successModal')" class="bg-[#24426b] hover:bg-[#1a3150] text-white px-10 py-2.5 rounded-xl font-semibold shadow-md transition duration-200">
            OK
        </button>
    </div>
</div>
@endif

@if(session('error'))
<div id="errorModal" class="fixed inset-0 z-50 bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-xs p-8 flex flex-col items-center text-center">
        <div class="w-16 h-16 bg-red-500 rounded-full flex items-center justify-center mb-6 shadow-lg shadow-red-100">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </div>
        <h2 class="text-lg font-bold text-gray-900 mb-8">
            {{ session('error') }}
        </h2>
        <button onclick="closeModal('errorModal')" class="bg-red-600 hover:bg-red-700 text-white px-10 py-2.5 rounded-xl font-semibold shadow-md transition duration-200">
            Tutup
        </button>
    </div>
</div>
@endif

<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

    function openEditModal(id, nama) {
        document.getElementById('edit_nama_jurusan').value = nama;
        document.getElementById('editForm').action = '/kurikulum/jurusan/' + id;
        openModal('editModal');
    }

    function openDeleteModal(id) {
        document.getElementById('deleteForm').action = '/kurikulum/jurusan/' + id;
        openModal('deleteModal');
    }
</script>
@endsection