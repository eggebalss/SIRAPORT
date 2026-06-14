<?php
namespace App\Imports;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SiswaImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // DOKUMENTASI: Abaikan baris jika kolom NIS kosong (mencegah error baris kosong di Excel)
            if (empty($row['nis'])) {
                continue;
            }

            // Cari kelas berdasarkan nama yang diketik di Excel
            $kelas = Kelas::where('nama_kelas', $row['nama_kelas'])->first();

            // DOKUMENTASI: Lakukan proses Update (jika ada) atau Create (jika belum ada)
            Siswa::updateOrCreate(
                ['nis' => $row['nis']], // 1. Cari siswa berdasarkan NIS ini
                [                       // 2. Jika ketemu, timpa namanya. Jika tidak, buat baru.
                    'nama_siswa' => $row['nama'],
                    'kelas_id'   => $kelas ? $kelas->id : null,
                ]
            );
        }
    }
}