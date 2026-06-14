<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ledger Nilai Kelas - {{ $kelas->nama_kelas }}</title>
    @vite(['resources/css/app.css'])
    <style>
        /* DOKUMENTASI: Mengatur kertas otomatis menjadi A4 Lanskap saat diprint/disave ke PDF */
        @page { size: A4 landscape; margin: 10mm; }
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; background-color: white; }
            .no-print { display: none !important; }
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px 8px; font-size: 11px; }
        th { text-align: center; font-weight: bold; background-color: #f3f4f6; }
    </style>
</head>
<body class="bg-gray-100 text-black font-sans min-h-screen">
    @php
        // Mengambil data semester dari mapel pertama yang tersedia
        $semester = $semuaMapelDiKelas->first()->semester ?? '-';
        $tahunAjaran = $semuaMapelDiKelas->first()->tahun_ajaran ?? '-';
    @endphp

    <div class="no-print bg-gray-900 text-white p-4 sticky top-0 z-50 shadow-md flex justify-center items-center gap-4">
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 px-6 py-2 rounded-lg font-bold flex items-center gap-2 transition shadow-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak Dokumen / Simpan PDF
        </button>
        <button onclick="window.close()" class="bg-gray-600 hover:bg-gray-700 px-6 py-2 rounded-lg font-bold transition shadow-lg">
            Tutup Tab Ini
        </button>
    </div>

    <div class="bg-white p-8 mx-auto shadow-sm" style="max-w: 29.7cm;">
        <div class="font-bold text-sm mb-6 uppercase text-center">
            <p>YAYASAN PENDIDIKAN PELITA RAYA</p>
            <p>SMKS TERPADU PELITA RAYA JAMBI</p>
            <p class="mt-2 text-base underline underline-offset-4">REKAPITULASI KUMPULAN NILAI (LEDGER)</p>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6 text-xs font-semibold uppercase">
            <div>
                <table style="border:none; width:100%;">
                    <tr><td style="border:none; padding:2px; width:120px;">NAMA SEKOLAH</td><td style="border:none; padding:2px;">: SMKS TERPADU PELITA RAYA</td></tr>
                    <tr><td style="border:none; padding:2px;">KELAS</td><td style="border:none; padding:2px;">: {{ $kelas->nama_kelas }}</td></tr>
                    <tr><td style="border:none; padding:2px;">JUMLAH SISWA</td><td style="border:none; padding:2px;">: {{ $siswa->count() }} ORANG</td></tr>
                </table>
            </div>
            <div>
                <table style="border:none; width:100%;">
                    <tr><td style="border:none; padding:2px; width:120px;">WALI KELAS</td><td style="border:none; padding:2px;">: {{ $kelas->waliKelas->nama_lengkap ?? 'Belum Ditentukan' }}</td></tr>
                    <tr><td style="border:none; padding:2px;">SEMESTER</td><td style="border:none; padding:2px;">: {{ strtoupper($semester) }}</td></tr>
                    <tr><td style="border:none; padding:2px;">TAHUN AJARAN</td><td style="border:none; padding:2px;">: {{ $tahunAjaran }}</td></tr>
                </table>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th rowspan="2" style="width: 30px;">NO</th>
                    <th rowspan="2" style="width: 250px; text-align: left;">NAMA SISWA</th>
                    <th colspan="{{ $semuaMapelDiKelas->count() }}" style="padding: 4px;">NILAI AKHIR MATA PELAJARAN</th>
                </tr>
                <tr>
                    @foreach($semuaMapelDiKelas as $pm)
                        <th style="padding: 4px; line-height: 1.2;">
                            {{ $pm->mataPelajaran->nama_mapel }}<br>
                            <span style="font-size: 9px; font-weight: normal; color: #555;">SKM: {{ $pm->mataPelajaran->skm }}</span>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($siswa as $index => $s)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $s->nama_siswa }}</td>
                    
                    @foreach($semuaMapelDiKelas as $pm)
                        @php
                            $nilaiSiswaMapel = $kumpulanNilai->where('siswa_id', $s->id)->where('pemetaan_id', $pm->id)->first();
                        @endphp
                        
                        <td style="text-align: center; font-weight: bold; {{ ($nilaiSiswaMapel && $nilaiSiswaMapel->nilai_akhir < $pm->mataPelajaran->skm) ? 'color: #dc2626;' : '' }}">
                            {{ $nilaiSiswaMapel ? $nilaiSiswaMapel->nilai_akhir : '-' }}
                        </td>
                    @endforeach
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $semuaMapelDiKelas->count() + 2 }}" style="text-align: center; padding: 20px; color: #666;">
                        Tidak ada data siswa di kelas ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 40px; display: flex; justify-content: flex-end; font-size: 12px;">
            <div style="text-align: center; width: 250px;">
                <p>Jambi, {{ now()->translatedFormat('d F Y') }}</p>
                <p style="margin-bottom: 70px;">Wali Kelas,</p>
                <p style="font-weight: bold; text-decoration: underline;">
                    {{ $kelas->waliKelas->nama_lengkap ?? '.......................................' }}
                </p>
            </div>
        </div>

    </div>
</body>
</html>