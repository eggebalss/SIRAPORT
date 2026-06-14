<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TemplateSiswaExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        // DOKUMENTASI: Mengubah header id_kelas menjadi nama_kelas
        return ['nis', 'nama', 'nama_kelas'];
    }

    public function array(): array
    {
        // DOKUMENTASI: Memberikan contoh pengisian dengan nama kelas yang nyata
        return [
            ['2026001', 'Andi Santoso', 'X RPL 1'],
            ['2026002', 'Budi Gunawan', 'XI BCF 2'],
        ];
    }
}