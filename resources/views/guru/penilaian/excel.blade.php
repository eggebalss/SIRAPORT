<table>
    <tr><td colspan="5" style="font-weight:bold;">YAYASAN PENDIDIKAN PELITA RAYA</td></tr>
    <tr><td colspan="5" style="font-weight:bold;">SMKS TERPADU PELITA RAYA JAMBI</td></tr>
    <tr><td colspan="5" style="font-weight:bold;">BLANKO NILAI SEMESTER {{ strtoupper($pemetaan->semester) }} {{ $pemetaan->tahun_ajaran }}</td></tr>
    <tr><td colspan="15"></td></tr>

    <tr><td colspan="2">NAMA SEKOLAH</td><td>: SMKS TERPADU PELITA RAYA</td></tr>
    <tr><td colspan="2">KELAS</td><td>: {{ $pemetaan->kelas->nama_kelas }}</td></tr>
    <tr><td colspan="2">JUMLAH SISWA</td><td>: {{ $siswa->count() }}</td></tr>
    <tr><td colspan="2">SEMESTER</td><td>: {{ strtoupper($pemetaan->semester) }}</td></tr>
    <tr><td colspan="2">NAMA GURU</td><td>: {{ $pemetaan->guru->nama_lengkap }}</td></tr>
    <tr><td colspan="2">MATA PELAJARAN</td><td>: {{ $pemetaan->mataPelajaran->nama_mapel }}</td></tr>
    <tr><td colspan="2">SKM</td><td>: {{ $pemetaan->mataPelajaran->skm }}</td></tr>
    <tr><td colspan="2">JENIS PENILAIAN</td><td>: AKHIR</td></tr>
    <tr><td colspan="15"></td></tr>

    <tr>
        <th rowspan="2" style="font-weight:bold; border:1px solid #000; text-align:center;">NO</th>
        <th rowspan="2" style="font-weight:bold; border:1px solid #000; text-align:left;">NAMA SISWA</th>
        <th colspan="4" style="font-weight:bold; border:1px solid #000; text-align:center;">TUJUAN PEMBELAJARAN 1</th>
        <th colspan="4" style="font-weight:bold; border:1px solid #000; text-align:center;">TUJUAN PEMBELAJARAN 2</th>
        <th colspan="3" style="font-weight:bold; border:1px solid #000; text-align:center;">PSAS</th>
        <th rowspan="2" style="font-weight:bold; border:1px solid #000; text-align:center;">NILAI RAPOR</th>
    </tr>
    <tr>
        <th style="font-weight:bold; border:1px solid #000;">T 1</th>
        <th style="font-weight:bold; border:1px solid #000;">T 2</th>
        <th style="font-weight:bold; border:1px solid #000;">UH</th>
        <th style="font-weight:bold; border:1px solid #000;">RATA2 TP</th>
        <th style="font-weight:bold; border:1px solid #000;">T 1</th>
        <th style="font-weight:bold; border:1px solid #000;">T 2</th>
        <th style="font-weight:bold; border:1px solid #000;">UH</th>
        <th style="font-weight:bold; border:1px solid #000;">RATA2 TP</th>
        <th style="font-weight:bold; border:1px solid #000;">UTS</th>
        <th style="font-weight:bold; border:1px solid #000;">UAS</th>
        <th style="font-weight:bold; border:1px solid #000;">RATA2 PSAS</th>
    </tr>

    @foreach($siswa as $index => $s)
    @php 
        $n = $nilaiSudahAda->get($s->id); 
        $rata_tp1 = $n ? round(($n->tp1_t1 + $n->tp1_t2 + $n->tp1_uh) / 3, 2) : 0;
        $rata_tp2 = $n ? round(($n->tp2_t1 + $n->tp2_t2 + $n->tp2_uh) / 3, 2) : 0;
        $rata_psas = $n ? round(($n->psas_uts + $n->psas_uas) / 2, 2) : 0;
    @endphp
    <tr>
        <td style="border:1px solid #000; text-align:center;">{{ $index + 1 }}</td>
        <td style="border:1px solid #000;">{{ $s->nama_siswa }}</td>
        <td style="border:1px solid #000;">{{ $n->tp1_t1 ?? '0' }}</td>
        <td style="border:1px solid #000;">{{ $n->tp1_t2 ?? '0' }}</td>
        <td style="border:1px solid #000;">{{ $n->tp1_uh ?? '0' }}</td>
        <td style="border:1px solid #000; font-weight:bold;">{{ $rata_tp1 }}</td>
        <td style="border:1px solid #000;">{{ $n->tp2_t1 ?? '0' }}</td>
        <td style="border:1px solid #000;">{{ $n->tp2_t2 ?? '0' }}</td>
        <td style="border:1px solid #000;">{{ $n->tp2_uh ?? '0' }}</td>
        <td style="border:1px solid #000; font-weight:bold;">{{ $rata_tp2 }}</td>
        <td style="border:1px solid #000;">{{ $n->psas_uts ?? '0' }}</td>
        <td style="border:1px solid #000;">{{ $n->psas_uas ?? '0' }}</td>
        <td style="border:1px solid #000; font-weight:bold;">{{ $rata_psas }}</td>
        <td style="border:1px solid #000; font-weight:bold;">{{ $n->nilai_akhir ?? '0' }}</td>
    </tr>
    @endforeach
</table>