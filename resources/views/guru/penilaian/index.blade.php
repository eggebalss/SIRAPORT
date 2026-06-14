@extends('layouts.app')
@section('title', 'Input Nilai Komponen')

@section('content')
<div class="mb-4">
    <a href="{{ route('guru.dashboard') }}" class="text-blue-600 hover:underline text-sm flex items-center gap-1 w-fit">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali ke Dashboard
    </a>
</div>
<div class = "flex flex-row justify-end items-center gap-3 mt-6 mb-4">
    <a href="{{ route('guru.penilaian.export', $pemetaan->id) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2 shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        Export ke Excel
    </a>
</div>

@if(in_array($pemetaan->status_validasi, ['menunggu_validasi', 'disetujui']))
<div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl text-amber-800 flex items-start gap-3">
    <svg class="w-5 h-5 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m0-6h.01M12 2a10 10 0 110 20 10 10 0 010-20z"></path></svg>
    <div>
        <h4 class="font-bold">Akses Pengubahan Dikunci</h4>
        <p class="text-sm mt-0.5">Laporan nilai ini telah diajukan atau telah disetujui oleh Kurikulum. Anda tidak dapat mengubah data nilai ini kecuali kurikulum menolak dan mengembalikannya ke status revisi.</p>
    </div>
</div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 mb-6">
    <div class="p-6 border-b border-gray-100 bg-gray-50/50 rounded-t-2xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-blue-50 text-blue-700 uppercase tracking-wide">
                {{ $pemetaan->kelas->nama_kelas }}
            </span>
            <h2 class="text-xl font-bold text-gray-800 mt-2">{{ $pemetaan->mataPelajaran->nama_mapel }}</h2>
            <p class="text-xs text-gray-400 mt-1">Ketuntasan Minimal (SKM): <strong class="text-gray-700">{{ $pemetaan->mataPelajaran->skm }}</strong></p>
        </div>
        <div class="sm:text-right">
            <p class="text-sm font-semibold text-gray-700">Semester {{ $pemetaan->semester }}</p>
            <p class="text-xs text-gray-400 mt-0.5">Tahun Ajaran: <span class="font-mono">{{ $pemetaan->tahun_ajaran }}</span></p>
        </div>
    </div>

    <form id="formInputNilai" action="{{ route('guru.penilaian.store', $pemetaan->id) }}" method="POST">
        @csrf
        <input type="hidden" name="action_type" id="action_type" value="draft">

        <div class="p-6 border-b border-gray-50 bg-white flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="w-full sm:w-72">
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Komponen / Nomor TP</label>
                <select name="nomor_tp" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" @if(in_array($pemetaan->status_validasi, ['menunggu_validasi', 'disetujui'])) disabled @endif>
                    <option value="TP 1" {{ (old('nomor_tp', $nilaiSudahAda->first()->nomor_tp ?? '') == 'TP 1') ? 'selected' : '' }}>Tujuan Pembelajaran 1 (TP 1)</option>
                    <option value="TP 2" {{ (old('nomor_tp', $nilaiSudahAda->first()->nomor_tp ?? '') == 'TP 2') ? 'selected' : '' }}>Tujuan Pembelajaran 2 (TP 2)</option>
                    <option value="TP 3" {{ (old('nomor_tp', $nilaiSudahAda->first()->nomor_tp ?? '') == 'TP 3') ? 'selected' : '' }}>Tujuan Pembelajaran 3 (TP 3)</option>
                </select>
            </div>

            <div class="text-right flex items-center gap-2">
                <span class="text-xs text-gray-400">Status Laporan:</span>
                @if($pemetaan->status_validasi === 'draft')
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">Draft (Belum Dikirim)</span>
                @elseif($pemetaan->status_validasi === 'menunggu_validasi')
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700 animate-pulse">Menunggu Validasi</span>
                @elseif($pemetaan->status_validasi === 'disetujui')
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700">Sudah Sah / Disetujui</span>
                @elseif($pemetaan->status_validasi === 'ditolak')
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700 font-bold">Butuh Revisi Kelayakan</span>
                @endif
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
                        <th class="p-3 text-center bg-emerald-50 text-emerald-800" rowspan="2">Nilai Akhir<br><span class="text-[10px] font-normal">(50% TP + 50% PSAS)</span></th>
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
                    @forelse($siswa as $index => $s)
                    @php $currentNilai = $nilaiSudahAda->get($s->id); @endphp
                    <tr class="hover:bg-gray-50/40 transition data-row">
                        <td class="p-3 text-center text-gray-400">{{ $index + 1 }}</td>
                        <td class="p-3 font-mono text-xs text-gray-500">{{ $s->nis }}</td>
                        <td class="p-3 font-medium text-gray-900 border-r border-gray-100">{{ $s->nama_siswa }}</td>
                        
                        <td class="p-2"><input type="number" name="nilai[{{ $s->id }}][tp1_t1]" value="{{ $currentNilai->tp1_t1 ?? '' }}" class="w-full text-center border border-gray-200 rounded py-1 text-sm focus:ring-1 focus:ring-blue-500 input-score" min="0" max="100"></td>
                        <td class="p-2"><input type="number" name="nilai[{{ $s->id }}][tp1_t2]" value="{{ $currentNilai->tp1_t2 ?? '' }}" class="w-full text-center border border-gray-200 rounded py-1 text-sm focus:ring-1 focus:ring-blue-500 input-score" min="0" max="100"></td>
                        <td class="p-2 border-r border-gray-100"><input type="number" name="nilai[{{ $s->id }}][tp1_uh]" value="{{ $currentNilai->tp1_uh ?? '' }}" class="w-full text-center border border-gray-200 rounded py-1 text-sm focus:ring-1 focus:ring-blue-500 input-score" min="0" max="100"></td>
                        
                        <td class="p-2"><input type="number" name="nilai[{{ $s->id }}][tp2_t1]" value="{{ $currentNilai->tp2_t1 ?? '' }}" class="w-full text-center border border-gray-200 rounded py-1 text-sm focus:ring-1 focus:ring-blue-500 input-score" min="0" max="100"></td>
                        <td class="p-2"><input type="number" name="nilai[{{ $s->id }}][tp2_t2]" value="{{ $currentNilai->tp2_t2 ?? '' }}" class="w-full text-center border border-gray-200 rounded py-1 text-sm focus:ring-1 focus:ring-blue-500 input-score" min="0" max="100"></td>
                        <td class="p-2 border-r border-gray-100"><input type="number" name="nilai[{{ $s->id }}][tp2_uh]" value="{{ $currentNilai->tp2_uh ?? '' }}" class="w-full text-center border border-gray-200 rounded py-1 text-sm focus:ring-1 focus:ring-blue-500 input-score" min="0" max="100"></td>
                        
                        <td class="p-2"><input type="number" name="nilai[{{ $s->id }}][psas_uts]" value="{{ $currentNilai->psas_uts ?? '' }}" class="w-full text-center border border-gray-200 rounded py-1 text-sm focus:ring-1 focus:ring-blue-500 input-score" min="0" max="100"></td>
                        <td class="p-2 border-r border-gray-100"><input type="number" name="nilai[{{ $s->id }}][psas_uas]" value="{{ $currentNilai->psas_uas ?? '' }}" class="w-full text-center border border-gray-200 rounded py-1 text-sm focus:ring-1 focus:ring-blue-500 input-score" min="0" max="100"></td>
                        
                        <td class="p-3 text-center font-bold bg-emerald-50/30 text-emerald-700 text-base live-average">
                            {{ $currentNilai->nilai_akhir ?? '0' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="p-8 text-center text-gray-400">Tidak ada siswa.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(!in_array($pemetaan->status_validasi, ['menunggu_validasi', 'disetujui']))
        <div class="p-6 border-t border-gray-100 bg-gray-50 rounded-b-2xl flex flex-col sm:flex-row justify-between gap-4">
            <p class="text-xs text-gray-400 max-w-md my-auto">
                Tips: Tombol <strong>Simpan Sebagai Draft</strong> memperbolehkan Anda mencicil nilai kapan saja. Tekan <strong>Ajukan Laporan</strong> jika seluruh nilai komponen telah rampung dimasukkan.
            </p>
            <div class="flex gap-3 justify-end">
                <button type="submit" onclick="document.getElementById('action_type').value='draft'" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-2 rounded-xl font-semibold shadow-sm transition">
                    Simpan Sebagai Draft
                </button>
                <button type="button" onclick="document.getElementById('confirmationSubmissionModal').classList.remove('hidden')" class="bg-[#24426b] hover:bg-[#1a3150] text-white px-6 py-2 rounded-xl font-semibold shadow-md shadow-blue-100 transition">
                    Ajukan Laporan
                </button>
            </div>
        </div>
        @endif
    </form>
</div>

<div id="confirmationSubmissionModal" class="fixed inset-0 z-50 hidden bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 text-center animate-fade-in">
        <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-4 mx-auto shadow-sm">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-4 7h4m-4 4h4m-5-4h.01M9 16h.01"></path></svg>
        </div>
        <h2 class="text-xl font-bold mb-2 text-gray-800">Ajukan Penilaian?</h2>
        <p class="text-sm text-gray-500 mb-8">Data akan dikirim ke Kurikulum untuk divalidasi. Form pengisian Anda akan otomatis terkunci demi integritas data.</p>
        
        <div class="flex justify-center gap-3">
            <button type="button" onclick="document.getElementById('action_type').value='ajukan'; document.getElementById('formInputNilai').submit();" class="bg-[#24426b] hover:bg-[#1a3150] text-white px-8 py-2.5 rounded-lg font-medium shadow transition">
                Ya, Kirim Sekarang
            </button>
            
            <button type="button" onclick="document.getElementById('confirmationSubmissionModal').classList.add('hidden')" class="bg-white hover:bg-gray-50 text-gray-800 px-8 py-2.5 rounded-lg font-medium shadow-sm border border-gray-200 transition">
                Periksa Kembali
            </button>
        </div>
    </div>
</div>

@if(session('success'))
<div id="successModal" class="fixed inset-0 z-50 bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-xs p-8 flex flex-col items-center text-center">
        <div class="w-16 h-16 bg-emerald-500 rounded-full flex items-center justify-center mb-6 shadow-lg shadow-emerald-100">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h2 class="text-lg font-bold text-gray-900 mb-8">{{ session('success') }}</h2>
        <button onclick="document.getElementById('successModal').classList.add('hidden')" class="bg-[#24426b] hover:bg-[#1a3150] text-white px-10 py-2.5 rounded-xl font-semibold shadow-md">OK</button>
    </div>
</div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // PENGATURAN BOBOT JAVASCRIPT (Ubah di sini juga jika ada revisi persentase)
        const BOBOT_TP = 0.50;
        const BOBOT_PSAS = 0.50;

        const rows = document.querySelectorAll('.data-row');

        rows.forEach(row => {
            const inputs = row.querySelectorAll('.input-score');
            const averageCell = row.querySelector('.live-average');

            function calculateRowAverage() {
                // Ambil nilai TP 1
                const tp1_t1 = parseFloat(inputs[0].value) || 0;
                const tp1_t2 = parseFloat(inputs[1].value) || 0;
                const tp1_uh = parseFloat(inputs[2].value) || 0;
                
                // Ambil nilai TP 2
                const tp2_t1 = parseFloat(inputs[3].value) || 0;
                const tp2_t2 = parseFloat(inputs[4].value) || 0;
                const tp2_uh = parseFloat(inputs[5].value) || 0;
                
                // Ambil nilai PSAS
                const psas_uts = parseFloat(inputs[6].value) || 0;
                const psas_uas = parseFloat(inputs[7].value) || 0;

                // Kalkulasi
                const rata_tp1 = (tp1_t1 + tp1_t2 + tp1_uh) / 3;
                const rata_tp2 = (tp2_t1 + tp2_t2 + tp2_uh) / 3;
                const total_rata_tp = (rata_tp1 + rata_tp2) / 2;
                const total_rata_psas = (psas_uts + psas_uas) / 2;

                const nilai_akhir = (total_rata_tp * BOBOT_TP) + (total_rata_psas * BOBOT_PSAS);

                averageCell.textContent = nilai_akhir.toFixed(2);
            }

            inputs.forEach(input => {
                input.addEventListener('input', calculateRowAverage);
            });
        });
    });
</script>
@endsection