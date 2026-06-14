<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// DOKUMENTASI: Kolom yang diizinkan untuk diisi secara massal oleh form Guru
#[Fillable([
    'pemetaan_id', 'siswa_id', 
    'tp1_t1', 'tp1_t2', 'tp1_uh', 
    'tp2_t1', 'tp2_t2', 'tp2_uh', 
    'psas_uts', 'psas_uas', 'nilai_akhir'
])]
class NilaiKomponen extends Model
{
    protected $table = 'nilai_komponen';

    /**
     * DOKUMENTASI: Relasi ke Pemetaan Mengajar (Skenario Kelas & Mapel)
     */
    public function pemetaan(): BelongsTo
    {
        return $this->belongsTo(PemetaanMengajar::class, 'pemetaan_id');
    }

    /**
     * DOKUMENTASI: Relasi ke Siswa pemilik nilai
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}