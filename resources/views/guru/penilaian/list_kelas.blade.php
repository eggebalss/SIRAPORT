@extends('layouts.app')
@section('title', 'Pilih Kelas Penilaian')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100">
    <div class="p-6 border-b border-gray-100">
        <h3 class="text-lg font-bold text-gray-800">Evaluasi & Input Nilai Komponen</h3>
        <p class="text-xs text-gray-400 mt-1">Silakan pilih salah satu kelas penugasan di bawah ini untuk memulai pengisian komponen nilai rapor.</p>
        
        <div class="flex flex-col sm:flex-row gap-3 mt-4">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" id="searchKelasMapel" placeholder="Cari nama kelas atau mata pelajaran..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm">
            </div>
            <div class="sm:w-48">
                <select id="filterSemester" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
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
                <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                    <th class="p-4 border-b font-semibold w-16">No</th>
                    <th class="p-4 border-b font-semibold">Nama Kelas</th>
                    <th class="p-4 border-b font-semibold">Mata Pelajaran</th>
                    <th class="p-4 border-b font-semibold text-center">Semester</th>
                    <th class="p-4 border-b font-semibold text-center">Tahun Ajaran</th>
                    <th class="p-4 border-b font-semibold text-center">Status Laporan</th>
                    <th class="p-4 border-b font-semibold text-center w-36">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                @forelse($kelasMengajar as $index => $item)
                <tr class="hover:bg-gray-50/50 transition border-b border-gray-50 last:border-0 data-row">
                    <td class="p-4 text-gray-400">{{ $index + 1 }}</td>
                    <td class="p-4 font-bold text-gray-900">{{ $item->kelas->nama_kelas ?? '-' }}</td>
                    <td class="p-4 text-blue-900 font-medium">{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                    <td class="p-4 text-center target-semester">{{ $item->semester }}</td>
                    <td class="p-4 text-center font-mono text-gray-500">{{ $item->tahun_ajaran }}</td>
                    <td class="p-4 text-center">
                        @if($item->status_validasi === 'draft')
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">Draft</span>
                        @elseif($item->status_validasi === 'menunggu_validasi')
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">Menunggu Validasi</span>
                        @elseif($item->status_validasi === 'disetujui')
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700">Disetujui</span>
                        @elseif($item->status_validasi === 'ditolak')
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">Butuh Revisi</span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <a href="{{ route('guru.penilaian.index', $item->id) }}" class="inline-block w-full text-center px-4 py-1.5 rounded-lg text-xs font-semibold shadow-sm transition {{ in_array($item->status_validasi, ['menunggu_validasi', 'disetujui']) ? 'bg-gray-100 hover:bg-gray-200 text-gray-700' : 'bg-[#24426b] hover:bg-[#1a3150] text-white' }}">
                            {{ in_array($item->status_validasi, ['menunggu_validasi', 'disetujui']) ? 'Lihat Nilai' : 'Isi Nilai' }}
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-8 text-center text-gray-400">Anda belum memiliki daftar penugasan mengajar semester ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchKelasMapel');
        const filterSem = document.getElementById('filterSemester');
        const rows = document.querySelectorAll('.data-row');

        function filterTable() {
            const txt = searchInput.value.toLowerCase();
            const sem = filterSem.value.toLowerCase();

            rows.forEach(row => {
                const kelas = row.cells[1].textContent.toLowerCase();
                const mapel = row.cells[2].textContent.toLowerCase();
                const semester = row.querySelector('.target-semester').textContent.toLowerCase();

                const matchTxt = kelas.includes(txt) || mapel.includes(txt);
                const matchSem = sem === "" || semester === sem;

                if(matchTxt && matchSem) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        searchInput.addEventListener('input', filterTable);
        filterSem.addEventListener('change', filterTable);
    });
</script>
@endsection