@extends('layouts.app')
@section('title', 'Kumpulan Nilai Rapor (Ledger)')

@section('content')
@php
    // DOKUMENTASI LOKAL: Memeriksa apakah semua mata pelajaran di kelas ini sudah disetujui kurikulum
    $isSemuaDisetujui = $semuaMapelDiKelas->where('status_validasi', '!=', 'disetujui')->isEmpty();
    
    // Mengambil semester dan tahun ajaran dari mapel pertama yang tersedia
    $semester = $semuaMapelDiKelas->first()->semester ?? '-';
    $tahunAjaran = $semuaMapelDiKelas->first()->tahun_ajaran ?? '-';
@endphp

<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <a href="{{ route('guru.rapor.index') }}" class="text-blue-600 hover:underline text-sm flex items-center gap-1 w-fit">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali ke Daftar Kelas Binan
    </a>

    <div class="flex gap-2">
        @if($isSemuaDisetujui && !$semuaMapelDiKelas->isEmpty())
            <a href="{{ route('guru.rapor.cetak', $kelas->id) }}" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-semibold transition flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Blanko / Simpan PDF
            </a>
        @else
            <button disabled class="bg-gray-100 text-gray-400 px-5 py-2 rounded-lg text-sm font-semibold cursor-not-allowed border border-gray-200" title="Belum semua mata pelajaran divalidasi oleh kurikulum">
                Cetak Terkunci (Belum Semua Mapel Valid)
            </button>
        @endif
    </div>
</div>

@if(!$isSemuaDisetujui)
<div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl text-amber-800 flex items-start gap-3 shadow-sm">
    <svg class="w-5 h-5 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
    <div>
        <h4 class="font-bold">Pencetakan Masih Terkunci</h4>
        <p class="text-sm mt-0.5">Tombol cetak akan aktif otomatis setelah seluruh Guru Mata Pelajaran mengisi nilai dan status validasinya disetujui oleh Kurikulum. Tanda bintang (*) menunjukkan nilai yang masih draft atau menunggu validasi.</p>
    </div>
</div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-blue-50 text-blue-700 uppercase tracking-wide">
                {{ $kelas->nama_kelas }}
            </span>
            <h2 class="text-xl font-bold text-gray-800 mt-2">Rekapitulasi Kumpulan Nilai Rapor (Ledger)</h2>
            <p class="text-sm text-gray-500 mt-1">Wali Kelas: <strong>{{ $kelas->waliKelas->nama_lengkap ?? 'Belum Ditentukan' }}</strong></p>
        </div>
        <div class="md:text-right">
            <p class="text-sm font-semibold text-gray-700">Semester: {{ strtoupper($semester) }}</p>
            <p class="text-xs text-gray-400 mt-0.5">Tahun Ajaran: <span class="font-mono">{{ $tahunAjaran }}</span></p>
        </div>
    </div>
    
    <div class="overflow-x-auto p-6">
        <table class="w-full text-left border-collapse min-w-[1000px] text-sm border border-gray-200">
            <thead>
                <tr class="bg-gray-100 text-gray-700 font-bold">
                    <th class="p-3 border border-gray-200 text-center w-12">NO</th>
                    <th class="p-3 border border-gray-200 min-w-[220px] text-left">NAMA SISWA</th>
                    
                    @foreach($semuaMapelDiKelas as $pm)
                        <th class="p-3 border border-gray-200 text-center text-xs uppercase bg-blue-50 text-blue-900 tracking-wider">
                            {{ $pm->mataPelajaran->nama_mapel }} <br>
                            <span class="text-[10px] font-normal text-gray-400">SKM: {{ $pm->mataPelajaran->skm }}</span>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="text-gray-700 divide-y divide-gray-100">
                @forelse($siswa as $index => $s)
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-3 border border-gray-200 text-center text-gray-500">{{ $index + 1 }}</td>
                    <td class="p-3 border border-gray-200 font-medium text-gray-900">{{ $s->nama_siswa }}</td>
                    
                    @foreach($semuaMapelDiKelas as $pm)
                        @php
                            $nilaiSiswaMapel = $kumpulanNilai->where('siswa_id', $s->id)->where('pemetaan_id', $pm->id)->first();
                        @endphp
                        <td class="p-3 border border-gray-200 text-center font-bold">
                            @if($nilaiSiswaMapel)
                                @if($pm->status_validasi === 'disetujui')
                                    <span class="{{ $nilaiSiswaMapel->nilai_akhir >= $pm->mataPelajaran->skm ? 'text-emerald-600' : 'text-red-600' }}">
                                        {{ $nilaiSiswaMapel->nilai_akhir }}
                                    </span>
                                @else
                                    <span class="text-amber-500 text-xs font-medium bg-amber-50 px-1.5 py-0.5 rounded" title="Menunggu Validasi Kurikulum">
                                        {{ $nilaiSiswaMapel->nilai_akhir }}*
                                    </span>
                                @endif
                            @else
                                <span class="text-gray-300 font-normal text-xs">-</span>
                            @endif
                        </td>
                    @endforeach
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $semuaMapelDiKelas->count() + 2 }}" class="p-8 text-center text-gray-400">
                        Tidak ada data siswa di kelas ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection