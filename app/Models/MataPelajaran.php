<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_mapel', 'skm'])]
class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran';
    
    // Relasi: Satu Mapel bisa diajarkan di banyak jadwal (Pemetaan)
    public function pemetaanMengajar(): HasMany
    {
        return $this->hasMany(PemetaanMengajar::class, 'mapel_id');
    }
}