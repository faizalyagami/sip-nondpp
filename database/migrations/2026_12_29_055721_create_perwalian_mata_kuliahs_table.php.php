<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('perwalian_mata_kuliahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->restrictOnDelete();
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliahs')->restrictOnDelete();
            $table->foreignId('tahun_akademik_id')->constrained('tahun_akademiks')->restrictOnDelete();
            $table->foreignId('diwalikan_oleh')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['mahasiswa_id', 'mata_kuliah_id', 'tahun_akademik_id'], 'perwalian_unique');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('perwalian_mata_kuliahs');
    }
};
