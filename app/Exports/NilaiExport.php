<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class NilaiExport implements FromView, ShouldAutoSize
{
    protected $pemetaan, $siswa, $nilaiSudahAda;

    // Menerima data dari Controller
    public function __construct($pemetaan, $siswa, $nilaiSudahAda)
    {
        $this->pemetaan = $pemetaan;
        $this->siswa = $siswa;
        $this->nilaiSudahAda = $nilaiSudahAda;
    }

    public function view(): View
    {
        // Mengarahkan ke file blade khusus cetak excel
        return view('guru.penilaian.excel', [
            'pemetaan' => $this->pemetaan,
            'siswa' => $this->siswa,
            'nilaiSudahAda' => $this->nilaiSudahAda
        ]);
    }
}