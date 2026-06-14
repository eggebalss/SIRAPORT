@extends('layouts.app')
@section('title', 'Data Siswa')

@section('content')
<div class="bg-white rounded-lg shadow-sm border border-gray-100 relative">
    
    <div class="p-6 border-b border-gray-100">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Daftar Siswa</h3>
            
            <div class="flex flex-wrap gap-3">
                <button onclick="openModal('importModal')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    Import Excel
                </button>
                
                <button onclick="openModal('addModal')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Siswa
                </button>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" id="searchInput" placeholder="Cari NIS atau Nama Siswa..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm">
            </div>
            
            <div class="sm:w-64">
                <select id="filterKelas" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none shadow-sm cursor-pointer" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%239CA3AF%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E'); background-repeat: no-repeat; background-position: right 1rem top 50%; background-size: 0.65rem auto;">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->nama_kelas }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-sm uppercase tracking-wider">
                    <th class="p-4 border-b font-medium w-24">No</th>
                    <th class="p-4 border-b font-medium">NIS</th>
                    <th class="p-4 border-b font-medium">Nama Siswa</th>
                    <th class="p-4 border-b font-medium">Kelas</th>
                    <th class="p-4 border-b font-medium text-center w-48">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                @forelse($siswa as $index => $item)
                <tr class="hover:bg-gray-50 transition border-b border-gray-50 last:border-0">
                    <td class="p-4">{{ $index + 1 }}</td>
                    <td class="p-4 font-mono text-gray-600">{{ $item->nis }}</td>
                    <td class="p-4 font-medium text-gray-900">{{ $item->nama_siswa }}</td>
                    <td class="p-4 text-gray-600">{{ $item->kelas->nama_kelas ?? 'Belum Ditentukan' }}</td>
                    <td class="p-4 flex justify-center gap-2">
                        <button onclick="openEditModal({{ $item->id }}, '{{ $item->nis }}', '{{ $item->nama_siswa }}', {{ $item->kelas_id }})" class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded hover:bg-yellow-200 transition">Edit</button>
                        <button onclick="openDeleteModal({{ $item->id }})" class="px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 transition">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-8 text-center text-gray-400">Belum ada data siswa yang terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="importModal" class="fixed inset-0 z-50 hidden bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
        <h2 class="text-xl font-bold mb-2 text-gray-800">Import Data Excel</h2>
        <p class="text-sm text-gray-500 mb-4">Pastikan format kolom Excel Anda: <strong>nis, nama, nama_kelas</strong> (sebagai header di baris 1).</p>
        
        <a href="{{ route('kurikulum.siswa.format') }}" class="inline-flex items-center gap-2 mb-6 text-sm font-semibold text-blue-600 hover:text-blue-800 bg-blue-50 px-4 py-2 rounded-lg transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            Download Format Excel Kosong
        </a>

        <form action="{{ route('kurikulum.siswa.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-4">
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition">
                    <input type="file" name="file_excel" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100" accept=".xlsx, .xls, .csv" required>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-8">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg font-medium shadow">Mulai Import</button>
                <button type="button" onclick="closeModal('importModal')" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-medium border border-gray-200">Batal</button>
            </div>
        </form>
    </div>
</div>

<div id="addModal" class="fixed inset-0 z-50 hidden bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
        <h2 class="text-xl font-bold mb-6 text-gray-800">Tambahkan Data Siswa</h2>
        <form action="{{ route('kurikulum.siswa.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Induk Siswa (NIS)</label>
                    <input type="text" name="nis" placeholder="Masukkan NIS Siswa" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Siswa</label>
                    <input type="text" name="nama_siswa" placeholder="Masukkan Nama Lengkap Siswa" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Kelas</label>
                    <select name="kelas_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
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
        <h2 class="text-xl font-bold mb-6 text-gray-800">Edit Data Siswa</h2>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Induk Siswa (NIS)</label>
                    <input type="text" id="edit_nis" name="nis" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Siswa</label>
                    <input type="text" id="edit_nama_siswa" name="nama_siswa" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Kelas</label>
                    <select id="edit_kelas_id" name="kelas_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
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
        <h2 class="text-xl font-bold mb-2 text-gray-800">Hapus Data Siswa</h2>
        <p class="text-gray-500 mb-8">Apakah anda yakin ingin menghapus data siswa ini? Semua riwayat nilai komponen rapor siswa bersangkutan ikut terhapus.</p>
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

<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

    /**
     * DOKUMENTASI DYNAMIC EDIT:
     * Menyuntikkan data baris tabel lama ke elemen input form edit modal secara instan via vanilla JS.
     */
    function openEditModal(id, nis, nama, kelasId) {
        document.getElementById('edit_nis').value = nis;
        document.getElementById('edit_nama_siswa').value = nama;
        document.getElementById('edit_kelas_id').value = kelasId;
        document.getElementById('editForm').action = '/kurikulum/siswa/' + id;
        openModal('editModal');
    }

    function openDeleteModal(id) {
        document.getElementById('deleteForm').action = '/kurikulum/siswa/' + id;
        openModal('deleteModal');
    }

    // FITUR REAL-TIME SEARCH & FILTER
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const filterKelas = document.getElementById('filterKelas');
        const tableRows = document.querySelectorAll('tbody tr');

        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const filterValue = filterKelas.value.toLowerCase();

            tableRows.forEach(row => {
                // Jangan filter baris "Data kosong"
                if (row.querySelector('td[colspan]')) return; 

                const nis = row.cells[1].textContent.toLowerCase();
                const nama = row.cells[2].textContent.toLowerCase();
                const kelas = row.cells[3].textContent.toLowerCase();

                const matchesSearch = nis.includes(searchTerm) || nama.includes(searchTerm);
                const matchesFilter = filterValue === "" || kelas === filterValue;

                if (matchesSearch && matchesFilter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        searchInput.addEventListener('input', filterTable);
        filterKelas.addEventListener('change', filterTable);
    });
</script>
@endsection