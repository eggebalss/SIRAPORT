@extends('layouts.app')
@section('title', 'Detail Validasi Nilai')

@section('content')
<div class="mb-4">
    <a href="{{ route('kurikulum.validasi.index') }}" class="text-blue-600 hover:underline text-sm flex items-center gap-1 w-fit">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali ke Daftar Validasi
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 relative mb-6">
    <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex flex-col md:flex-row justify-between rounded-t-2xl gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">{{ $pemetaan->mataPelajaran->nama_mapel }}</h2>
            <p class="text-gray-600 text-sm mt-1">Pengajar: <strong>{{ $pemetaan->guru->nama_lengkap }}</strong></p>
        </div>
        <div class="md:text-right">
            <h3 class="text-lg font-bold text-gray-800">{{ $pemetaan->kelas->nama_kelas }}</h3>
            <p class="text-gray-600 text-sm mt-1">Semester {{ $pemetaan->semester }} - TA {{ $pemetaan->tahun_ajaran }}</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[1000px]">
            <thead>
                <tr class="bg-gray-100 text-gray-600 text-xs uppercase tracking-wider border-b border-gray-200">
                    <th class="p-3 text-center border-r border-white" colspan="3">Data Siswa</th>
                    <th class="p-3 text-center border-r border-white bg-blue-50/50" colspan="3">TP 1</th>
                    <th class="p-3 text-center border-r border-white bg-indigo-50/50" colspan="3">TP 2</th>
                    <th class="p-3 text-center border-r border-white bg-purple-50/50" colspan="2">PSAS</th>
                    <th class="p-3 text-center bg-emerald-50 text-emerald-800" rowspan="2">Nilai Akhir</th>
                </tr>
                <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                    <th class="p-3 font-semibold w-12 text-center">No</th>
                    <th class="p-3 font-semibold w-24">NIS</th>
                    <th class="p-3 font-semibold min-w-[150px] border-r border-gray-200">Nama Siswa</th>
                    
                    <th class="p-2 font-semibold text-center w-16">Tug 1</th>
                    <th class="p-2 font-semibold text-center w-16">Tug 2</th>
                    <th class="p-2 font-semibold text-center w-16 border-r border-gray-200">UH</th>
                    
                    <th class="p-2 font-semibold text-center w-16">Tug 1</th>
                    <th class="p-2 font-semibold text-center w-16">Tug 2</th>
                    <th class="p-2 font-semibold text-center w-16 border-r border-gray-200">UH</th>
                    
                    <th class="p-2 font-semibold text-center w-16">UTS</th>
                    <th class="p-2 font-semibold text-center w-16 border-r border-gray-200">UAS</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm divide-y divide-gray-100">
                @forelse($pemetaan->nilaiKomponen as $index => $nilai)
                <tr class="hover:bg-gray-50/40 transition">
                    <td class="p-3 text-center text-gray-400">{{ $index + 1 }}</td>
                    <td class="p-3 font-mono text-xs text-gray-500">{{ $nilai->siswa->nis ?? '-' }}</td>
                    <td class="p-3 font-medium text-gray-900 border-r border-gray-100">{{ $nilai->siswa->nama_siswa ?? '-' }}</td>
                    
                    <td class="p-3 text-center">{{ $nilai->tp1_t1 }}</td>
                    <td class="p-3 text-center">{{ $nilai->tp1_t2 }}</td>
                    <td class="p-3 text-center border-r border-gray-100">{{ $nilai->tp1_uh }}</td>
                    
                    <td class="p-3 text-center">{{ $nilai->tp2_t1 }}</td>
                    <td class="p-3 text-center">{{ $nilai->tp2_t2 }}</td>
                    <td class="p-3 text-center border-r border-gray-100">{{ $nilai->tp2_uh }}</td>
                    
                    <td class="p-3 text-center">{{ $nilai->psas_uts }}</td>
                    <td class="p-3 text-center border-r border-gray-100">{{ $nilai->psas_uas }}</td>
                    
                    <td class="p-3 text-center font-bold bg-emerald-50/30 text-emerald-700 text-base">
                        {{ $nilai->nilai_akhir }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="12" class="p-8 text-center text-gray-400">Belum ada rincian nilai yang diinputkan oleh Guru.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@if($pemetaan->status_validasi === 'menunggu_validasi')
    <div class="p-6 border-t border-gray-100 bg-gray-50 rounded-b-2xl flex justify-end gap-4">
        <button onclick="document.getElementById('rejectModal').classList.remove('hidden')" class="px-6 py-2.5 bg-white border border-red-500 text-red-600 font-semibold rounded-lg hover:bg-red-50 transition shadow-sm">
            Tolak Laporan
        </button>
        <form action="{{ route('kurikulum.validasi.approve', $pemetaan->id) }}" method="POST">
            @csrf
            <button type="submit" class="px-6 py-2.5 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 transition shadow-md flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Validasi Laporan
            </button>
        </form>
    </div>
    
    @elseif($pemetaan->status_validasi === 'disetujui')
    <div class="p-6 border-t border-gray-100 bg-gray-50 rounded-b-2xl flex justify-between items-center">
        <div class="flex items-center gap-2 text-emerald-600 font-semibold bg-emerald-50 px-4 py-2 rounded-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Laporan Telah Divalidasi
        </div>
        <button onclick="document.getElementById('cancelModal').classList.remove('hidden')" class="px-5 py-2.5 bg-white border border-orange-500 text-orange-600 font-semibold rounded-lg hover:bg-orange-50 transition shadow-sm flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Batalkan Validasi
        </button>
    </div>
    @endif
</div>

<div id="rejectModal" class="fixed inset-0 z-50 hidden bg-gray-900/40 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-8">
        <div class="flex justify-between items-center mb-2">
            <h2 class="text-xl font-bold text-gray-800">Konfirmasi Penolakan</h2>
            <button onclick="document.getElementById('rejectModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
        <p class="text-sm text-gray-500 mb-6">Berikan alasan kenapa nilai ditolak agar guru bisa memperbaikinya.</p>
        <form action="{{ route('kurikulum.validasi.reject', $pemetaan->id) }}" method="POST">
            @csrf
            <div class="mb-6">
                <textarea name="catatan_revisi" rows="4" placeholder="Ketik alasan penolakan di sini..." class="w-full bg-gray-50 border border-gray-200 rounded-xl p-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500 resize-none" required></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')" class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg transition">Batal</button>
                <button type="submit" class="px-6 py-2.5 bg-[#d32f2f] hover:bg-[#b71c1c] text-white font-semibold rounded-lg shadow-md transition">Kirim</button>
            </div>
        </form>
    </div>
</div>

<div id="cancelModal" class="fixed inset-0 z-50 hidden bg-gray-900/40 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-8">
        <div class="flex justify-between items-center mb-2">
            <h2 class="text-xl font-bold text-gray-800">Batalkan Validasi Nilai</h2>
            <button onclick="document.getElementById('cancelModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
        <p class="text-sm text-gray-500 mb-6">Tindakan ini akan mengembalikan akses edit nilai kepada Guru. Silakan berikan instruksi perbaikan untuk Guru.</p>
        <form action="{{ route('kurikulum.validasi.cancel', $pemetaan->id) }}" method="POST">
            @csrf
            <div class="mb-6">
                <textarea name="catatan_revisi" rows="4" placeholder="Contoh: Tolong perbaiki nilai siswa bernama Budi karena ada ujian susulan..." class="w-full bg-orange-50/50 border border-orange-200 rounded-xl p-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-orange-500 resize-none" required></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('cancelModal').classList.add('hidden')" class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg transition">Tutup</button>
                <button type="submit" class="px-6 py-2.5 bg-orange-500 hover:bg-orange-600 text-white font-semibold rounded-lg shadow-md transition">Cabut Validasi</button>
            </div>
        </form>
    </div>
</div>
@endsection