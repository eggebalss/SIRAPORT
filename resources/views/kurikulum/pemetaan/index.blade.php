@extends('layouts.app')
@section('title', 'Pemetaan Mengajar')

@section('content')
<div class="bg-white rounded-lg shadow-sm border border-gray-100 relative">
    
    <div class="p-6 border-b border-gray-100">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <h3 class="text-lg font-semibold text-gray-800">Distribusi Tugas Mengajar Guru</h3>
            <button onclick="openModal('addModal')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2 shadow-sm">
                + Tambah Pemetaan
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="relative sm:col-span-2">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" id="pemetaanSearch" placeholder="Cari nama guru atau mata pelajaran..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm">
            </div>
            
            <div>
                <select id="filterKelas" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->nama_kelas }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select id="filterSemester" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
                    <option value="">Semua Semester</option>
                    <option value="Ganjil">Ganjil</option>
                    <option value="Genap">Genap</option>
                </select>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-sm uppercase tracking-wider">
                    <th class="p-4 border-b font-medium w-16">No</th>
                    <th class="p-4 border-b font-medium">Nama Guru</th>
                    <th class="p-4 border-b font-medium">Mata Pelajaran</th>
                    <th class="p-4 border-b font-medium">Kelas</th>
                    <th class="p-4 border-b font-medium">Semester</th>
                    <th class="p-4 border-b font-medium">Tahun Ajaran</th>
                    <th class="p-4 border-b font-medium text-center w-44">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                @forelse($pemetaan as $index => $item)
                <tr class="hover:bg-gray-50 transition border-b border-gray-50 last:border-0">
                    <td class="p-4">{{ $index + 1 }}</td>
                    <td class="p-4 font-semibold text-gray-900">{{ $item->guru->nama_lengkap ?? '-' }}</td>
                    <td class="p-4 text-blue-900 font-medium">{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                    <td class="p-4 font-bold text-gray-800">{{ $item->kelas->nama_kelas ?? '-' }}</td>
                    <td class="p-4">{{ $item->semester }}</td>
                    <td class="p-4 font-mono text-gray-600">{{ $item->tahun_ajaran }}</td>
                    <td class="p-4 flex justify-center gap-2">
                        <button onclick="openEditModal({{ $item->id }}, {{ $item->guru_id }}, {{ $item->mapel_id }}, {{ $item->kelas_id }}, '{{ $item->semester }}', '{{ $item->tahun_ajaran }}')" class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded hover:bg-yellow-200 transition">Edit</button>
                        <button onclick="openDeleteModal({{ $item->id }})" class="px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 transition">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="p-8 text-center text-gray-400">Belum ada distribusi tugas mengajar guru.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="addModal" class="fixed inset-0 z-50 hidden bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-lg p-6">
        <h2 class="text-xl font-bold mb-6 text-gray-800">Tambah Pemetaan Mengajar</h2>
        <form action="{{ route('kurikulum.pemetaan.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Guru Pendidik</label>
                    <select name="guru_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">-- Pilih Guru --</option>
                        @foreach($guru as $g)
                            <option value="{{ $g->id }}">{{ $g->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Mata Pelajaran</label>
                    <select name="mapel_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">-- Pilih Mapel --</option>
                        @foreach($mapel as $m)
                            <option value="{{ $m->id }}">{{ $m->nama_mapel }} (SKM: {{ $m->skm }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Target Kelas</label>
                    <select name="kelas_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Semester</label>
                        <select name="semester" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tahun Ajaran</label>
                        <input type="text" name="tahun_ajaran" placeholder="Contoh: 2025/2026" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-8">
                <button type="submit" class="bg-[#24426b] hover:bg-[#1a3150] text-white px-6 py-2 rounded-lg font-medium shadow">Simpan Pemetaan</button>
                <button type="button" onclick="closeModal('addModal')" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-medium border border-gray-200">Batal</button>
            </div>
        </form>
    </div>
</div>

<div id="editModal" class="fixed inset-0 z-50 hidden bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-lg p-6">
        <h2 class="text-xl font-bold mb-6 text-gray-800">Edit Pemetaan Mengajar</h2>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Guru Pendidik</label>
                    <select id="edit_guru_id" name="guru_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        @foreach($guru as $g)
                            <option value="{{ $g->id }}">{{ $g->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Mata Pelajaran</label>
                    <select id="edit_mapel_id" name="mapel_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        @foreach($mapel as $m)
                            <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Target Kelas</label>
                    <select id="edit_kelas_id" name="kelas_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Semester</label>
                        <select id="edit_semester" name="semester" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tahun Ajaran</label>
                        <input type="text" id="edit_tahun_ajaran" name="tahun_ajaran" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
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
        <h2 class="text-xl font-bold mb-2 text-gray-800">Hapus Pemetaan Mengajar</h2>
        <p class="text-gray-500 mb-8">Apakah anda yakin? Menghapus pemetaan mengajar ini akan mencabut wewenang input nilai guru di kelas tersebut.</p>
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
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

    function openEditModal(id, guruId, mapelId, kelasId, semester, tahunAjaran) {
        document.getElementById('edit_guru_id').value = guruId;
        document.getElementById('edit_mapel_id').value = mapelId;
        document.getElementById('edit_kelas_id').value = kelasId;
        document.getElementById('edit_semester').value = semester;
        document.getElementById('edit_tahun_ajaran').value = tahunAjaran;
        document.getElementById('editForm').action = '/kurikulum/pemetaan/' + id;
        openModal('editModal');
    }

    function openDeleteModal(id) {
        document.getElementById('deleteForm').action = '/kurikulum/pemetaan/' + id;
        openModal('deleteModal');
    }

    // DOKUMENTASI SCRIPT: Logika penyaringan multi-filter (Search text + Dropdown Kelas + Dropdown Semester)
    document.addEventListener('DOMContentLoaded', function() {
        const pemetaanSearch = document.getElementById('pemetaanSearch');
        const filterKelas = document.getElementById('filterKelas');
        const filterSemester = document.getElementById('filterSemester');
        const rows = document.querySelectorAll('tbody tr');

        function executeFilter() {
            const searchVal = pemetaanSearch.value.toLowerCase();
            const kelasVal = filterKelas.value.toLowerCase();
            const semesterVal = filterSemester.value.toLowerCase();

            rows.forEach(row => {
                if (row.querySelector('td[colspan]')) return;

                const namaGuru = row.cells[1].textContent.toLowerCase();
                const namaMapel = row.cells[2].textContent.toLowerCase();
                const namaKelas = row.cells[3].textContent.toLowerCase();
                const semText = row.cells[4].textContent.toLowerCase();

                const matchesSearch = namaGuru.includes(searchVal) || namaMapel.includes(searchVal);
                const matchesKelas = kelasVal === "" || namaKelas === kelasVal;
                const matchesSemester = semesterVal === "" || semText === semesterVal;

                if (matchesSearch && matchesKelas && matchesSemester) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        pemetaanSearch.addEventListener('input', executeFilter);
        filterKelas.addEventListener('change', executeFilter);
        filterSemester.addEventListener('change', executeFilter);
    });
</script>
@endsection