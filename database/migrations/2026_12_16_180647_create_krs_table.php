
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('krs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswa')
                ->cascadeOnDelete();

            $table->foreignId('jadwal_kuliah_id')
                ->constrained('jadwal_kuliah')
                ->cascadeOnDelete();

            $table->string('tahun_akademik', 20);

            $table->enum('semester', ['Ganjil', 'Genap']);

            $table->enum('status', [
                'menunggu',
                'disetujui',
                'ditolak'
            ])->default('menunggu');

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->unique(
                [
                    'mahasiswa_id',
                    'jadwal_kuliah_id',
                    'tahun_akademik',
                    'semester'
                ],
                'krs_mahasiswa_jadwal_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('krs');
    }
};
