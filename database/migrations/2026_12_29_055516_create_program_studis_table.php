<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('program_studis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fakultas_id')->constrained('fakultas')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('kode', 20)->unique();
            $table->string('nama');
            $table->string('jenjang', 10)->default('S1'); // S1, D3, S2
            $table->timestamps();
            $table->softDeletes();
            $table->index('nama');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('program_studis');
    }
};
