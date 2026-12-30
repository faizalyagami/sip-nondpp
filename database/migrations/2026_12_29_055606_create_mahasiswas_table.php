<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('program_studi_id')->constrained('program_studis')->restrictOnDelete();
            $table->string('npm', 20)->unique();
            $table->string('nama_lengkap');
            $table->string('email')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->year('angkatan');
            $table->enum('status', ['aktif', 'cuti', 'lulus', 'nonaktif'])->default('aktif');
            $table->timestamps();
            $table->softDeletes();
            $table->index('nama_lengkap');
            $table->index(['program_studi_id', 'angkatan']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};
