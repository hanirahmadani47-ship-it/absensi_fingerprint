
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sesi_perkuliahan_id')
                ->constrained('sesi_perkuliahan')
                ->cascadeOnDelete();

            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswa')
                ->cascadeOnDelete();

            $table->dateTime('waktu_absensi')->nullable();

            $table->enum('status', [
                'hadir',
                'terlambat',
                'izin',
                'sakit',
                'alpha'
            ])->default('hadir');

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->unique(
                ['sesi_perkuliahan_id', 'mahasiswa_id'],
                'absensi_sesi_mahasiswa_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
