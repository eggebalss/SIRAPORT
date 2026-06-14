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
            Schema::create('pemetaan_mengajar', function (Blueprint $table) {
                $table->id();
                $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('mapel_id')->constrained('mata_pelajaran')->cascadeOnDelete();
                $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
                $table->string('semester'); 
                $table->string('tahun_ajaran');
                $table->enum('status_validasi', ['draft', 'menunggu_validasi', 'disetujui', 'ditolak'])->default('draft');
                $table->text('catatan_revisi')->nullable();
                $table->timestamps();
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('pemetaan_mengajar');
        }
    };
