<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// DOKUMENTASI: Mendaftarkan kolom yang aman diisi secara massal (Mass Assignment) via form input
#[Fillable(['guru_id', 'mapel_id', 'kelas_id', 'semester', 'tahun_ajaran', 'status_validasi'])]
class PemetaanMengajar extends Model
{
    // DOKUMENTASI: Menegaskan nama tabel di database sesuai dengan aturan migration Anda
    protected $table = 'pemetaan_mengajar';

    /**
     * DOKUMENTASI: Relasi BelongsTo (Many-to-One)
     * Menghubungkan ke tabel users untuk mengetahui siapa Guru yang mengajar.
     */
    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    /**
     * DOKUMENTASI: Relasi BelongsTo (Many-to-One)
     * Menghubungkan ke tabel mata_pelajaran untuk mengetahui mata pelajaran yang diampu.
     */
    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }

    /**
     * DOKUMENTASI: Relasi BelongsTo (Many-to-One)
     * Menghubungkan ke tabel kelas untuk mengetahui target kelas yang diajar.
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * DOKUMENTASI: Relasi HasMany (One-to-Many)
     * Menghubungkan ke tabel nilai_komponens untuk melacak nilai-nilai yang sudah diinput guru pada pemetaan ini.
     */
    public function nilaiKomponen(): HasMany
    {
        return $this->hasMany(NilaiKomponen::class, 'pemetaan_id');
    }
}