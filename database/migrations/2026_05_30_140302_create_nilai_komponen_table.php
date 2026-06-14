<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nilai_komponen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemetaan_id')->constrained('pemetaan_mengajar')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            
            // Kolom Nilai TP 1
            $table->float('tp1_t1')->default(0);
            $table->float('tp1_t2')->default(0);
            $table->float('tp1_uh')->default(0);
            
            // Kolom Nilai TP 2
            $table->float('tp2_t1')->default(0);
            $table->float('tp2_t2')->default(0);
            $table->float('tp2_uh')->default(0);
            
            // Kolom Nilai PSAS
            $table->float('psas_uts')->default(0);
            $table->float('psas_uas')->default(0);
            
            // Kolom Hasil Akhir
            $table->float('nilai_akhir')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_komponen');
    }
};
