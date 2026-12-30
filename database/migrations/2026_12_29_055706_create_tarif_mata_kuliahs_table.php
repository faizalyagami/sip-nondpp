<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tarif_mata_kuliahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliahs')->restrictOnDelete();
            $table->foreignId('tahun_akademik_id')->constrained('tahun_akademiks')->restrictOnDelete();
            $table->decimal('tarif_normal', 15, 2);
            $table->decimal('diskon', 15, 2)->default(0);
            $table->decimal('tarif_akhir', 15, 2); // dihitung di service
            $table->date('tanggal_berlaku');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['mata_kuliah_id', 'tahun_akademik_id']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('tarif_mata_kuliahs');
    }
};
