<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mata_kuliahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_studi_id')->constrained('program_studis')->restrictOnDelete();
            $table->string('kode', 20)->unique();
            $table->string('nama');
            $table->unsignedTinyInteger('sks')->default(2);
            $table->enum('jenis_pembayaran', ['non_dpp', 'praktikum', 'seminar', 'lainnya'])->default('non_dpp');
            $table->decimal('tarif_default', 15, 2)->default(0);
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index('nama');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('mata_kuliahs');
    }
};
