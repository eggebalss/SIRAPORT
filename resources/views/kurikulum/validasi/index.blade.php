@extends('layouts.app')
@section('title', 'Validasi Data')

@section('content')
<div class="bg-white rounded-lg shadow-sm border border-gray-100">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800">Daftar Laporan Nilai Guru</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-sm uppercase tracking-wider">
                    <th class="p-4 border-b font-medium w-16">No</th>
                    <th class="p-4 border-b font-medium">Kelas</th>
                    <th class="p-4 border-b font-medium">Mata Pelajaran</th>
                    <th class="p-4 border-b font-medium">Guru Pengampu</th>
                    <th class="p-4 border-b font-medium text-center">Tanggal Diajukan</th>
                    <th class="p-4 border-b font-medium text-center">Status</th>
                    <th class="p-4 border-b font-medium text-center w-24">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                @forelse($laporan as $index => $item)
                <tr class="hover:bg-gray-50 transition border-b border-gray-50 last:border-0">
                    <td class="p-4">{{ $index + 1 }}</td>
                    <td class="p-4 font-bold text-gray-800">{{ $item->kelas->nama_kelas }}</td>
                    <td class="p-4 text-gray-900 font-medium">{{ $item->mataPelajaran->nama_mapel }}</td>
                    <td class="p-4 font-semibold text-gray-700">{{ $item->guru->nama_lengkap }}</td>
                    
                    <!-- DOKUMENTASI: Format Tanggal Menggunakan Carbon bawaan Laravel -->
                    <td class="p-4 text-center text-gray-600">
                        {{ \Carbon\Carbon::parse($item->updated_at)->translatedFormat('d F Y') }}
                    </td>
                    
                    <td class="p-4 text-center">
                        @if($item->status_validasi === 'menunggu_validasi')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-amber-400 text-white">Menunggu Validasi</span>
                        @elseif($item->status_validasi === 'disetujui')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-emerald-500 text-white">Sudah Tervalidasi</span>
                        @elseif($item->status_validasi === 'ditolak')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-500 text-white">Menunggu Revisi</span>
                        @endif
                    </td>
                    <td class="p-4 flex justify-center">
                        <a href="{{ route('kurikulum.validasi.show', $item->id) }}" class="p-2 text-gray-500 hover:text-gray-800 transition" title="Lihat Detail Nilai">
                            <!-- Icon Mata (Eye) -->
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="p-8 text-center text-gray-400">Belum ada laporan nilai yang diajukan oleh guru.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection