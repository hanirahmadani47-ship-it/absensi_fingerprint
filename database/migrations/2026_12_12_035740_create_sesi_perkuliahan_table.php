
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesi_perkuliahan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jadwal_kuliah_id')
                ->constrained('jadwal_kuliah')
                ->cascadeOnDelete();

            $table->foreignId('perangkat_id')
                ->nullable()
                ->constrained('perangkat')
                ->nullOnDelete();

            $table->unsignedTinyInteger('pertemuan_ke');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai')->nullable();

            $table->enum('status', ['belum_dibuka', 'berlangsung', 'selesai'])
                ->default('belum_dibuka');

            $table->timestamps();

            $table->unique(['jadwal_kuliah_id', 'pertemuan_ke']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_perkuliahan');
    }
};
