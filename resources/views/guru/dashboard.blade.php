@extends('layouts.app')
@section('title', 'Beranda Guru')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Kelas Diampu</p>
            <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $totalKelas }}</h3>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Status Draft</p>
            <h3 class="text-3xl font-bold text-gray-600 mt-1">{{ $totalDraft }}</h3>
        </div>
        <div class="w-12 h-12 rounded-xl bg-gray-50 flex items-center justify-center text-gray-500">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Menunggu Validasi</p>
            <h3 class="text-3xl font-bold text-amber-600 mt-1">{{ $totalPending }}</h3>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Selesai Validasi</p>
            <h3 class="text-3xl font-bold text-emerald-600 mt-1">{{ $totalDisetujui }}</h3>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100">
    <div class="p-6 border-b border-gray-100">
        <h3 class="text-lg font-bold text-gray-800">Daftar Penugasan Mengajar Anda</h3>
        <p class="text-xs text-gray-400 mt-1">Silakan pilih kelas di bawah untuk menginput nilai komponen maupun mencetak rapor siswa.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="p-4 border-b font-semibold w-16">No</th>
                    <th class="p-4 border-b font-semibold">Nama Kelas</th>
                    <th class="p-4 border-b font-semibold">Mata Pelajaran</th>
                    <th class="p-4 border-b font-semibold text-center">Semester</th>
                    <th class="p-4 border-b font-semibold text-center">Tahun Ajaran</th>
                    <th class="p-4 border-b font-semibold text-center">Status Validasi</th>
                    <th class="p-4 border-b font-semibold text-center w-40">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                @forelse($kelasMengajar as $index => $item)
                <tr class="hover:bg-gray-50/50 transition border-b border-gray-50 last:border-0">
                    <td class="p-4 text-gray-400">{{ $index + 1 }}</td>
                    <td class="p-4 font-bold text-gray-900">{{ $item->kelas->nama_kelas ?? '-' }}</td>
                    <td class="p-4 text-blue-900 font-medium">{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                    <td class="p-4 text-center">{{ $item->semester }}</td>
                    <td class="p-4 text-center font-mono text-gray-500">{{ $item->tahun_ajaran }}</td>
                    <td class="p-4 text-center">
                        @if($item->status_validasi === 'draft')
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">Draft</span>
                        @elseif($item->status_validasi === 'menunggu_validasi')
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">Menunggu Validasi</span>
                        @elseif($item->status_validasi === 'disetujui')
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700">Disetujui</span>
                        @elseif($item->status_validasi === 'ditolak')
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700 animate-pulse">Butuh Revisi</span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <a href="{{ route('guru.penilaian.index', $item->id) }}" 
                        class="inline-block bg-[#24426b] hover:bg-[#1a3150] text-white px-4 py-1.5 rounded-lg text-xs font-semibold shadow-sm transition">
                        Input Nilai
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-8 text-center text-gray-400">
                        Anda belum ditugaskan mengajar di kelas manapun pada semester ini oleh Kurikulum.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection