<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nis', 'nama_siswa', 'kelas_id'])]
class Siswa extends Model
{
    protected $table = 'siswa';

    // Relasi: Siswa ini ada di Kelas apa?
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // Relasi: Siswa memiliki banyak nilai dari berbagai mapel
    public function nilaiKomponen(): HasMany
    {
        return $this->hasMany(NilaiKomponen::class, 'siswa_id');
    }
}